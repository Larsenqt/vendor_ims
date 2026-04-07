<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorInvitation;
use App\Models\CooperationRequest;
use App\Models\CooperationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvitationAcceptedMail;
use App\Mail\InvitationRejectedMail;

class VendorInvitationController extends Controller
{
    /**
     * Display list of invitations for vendor
     */
    public function index(Request $request)
    {
        $vendor = auth()->user()->vendor;

        if (!$vendor) {
            return redirect()->route('vendor.dashboard')
                ->with('error', 'Vendor profile not found.');
        }

        $query = VendorInvitation::where('vendor_id', $vendor->id)
            ->with(['sender', 'cooperationRequest'])
            ->latest();

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $invitations = $query->paginate(10)->withQueryString();

        // Stats
        $stats = [
            'total' => VendorInvitation::where('vendor_id', $vendor->id)->count(),
            'pending' => VendorInvitation::where('vendor_id', $vendor->id)->where('status', 'pending')->count(),
            'accepted' => VendorInvitation::where('vendor_id', $vendor->id)->where('status', 'accepted')->count(),
            'rejected' => VendorInvitation::where('vendor_id', $vendor->id)->where('status', 'rejected')->count(),
        ];

        return view('vendor.invitations.index', compact('invitations', 'stats'));
    }

    /**
     * Show invitation details
     */
    public function show(VendorInvitation $invitation)
    {
        $vendor = auth()->user()->vendor;

        if ($invitation->vendor_id !== $vendor->id) {
            abort(403, 'Unauthorized access.');
        }

        $invitation->load(['sender', 'cooperationRequest']);
        return view('vendor.invitations.show', compact('invitation'));
    }

    /**
     * View document in browser (for vendor)
     */
    public function viewDocument(VendorInvitation $invitation)
    {
        $vendor = auth()->user()->vendor;

        if ($invitation->vendor_id !== $vendor->id) {
            abort(403, 'Unauthorized access.');
        }

        if (!$invitation->document_path || !Storage::disk('public')->exists($invitation->document_path)) {
            return back()->with('error', 'Document not found.');
        }

        $filePath = Storage::disk('public')->path($invitation->document_path);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        
        $contentTypes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        $contentType = $contentTypes[$extension] ?? 'application/octet-stream';

        return response()->file($filePath, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="' . $invitation->document_name . '"'
        ]);
    }

    /**
     * Download invitation document (for vendor)
     */
    public function downloadDocument(VendorInvitation $invitation)
    {
        $vendor = auth()->user()->vendor;

        if ($invitation->vendor_id !== $vendor->id) {
            abort(403, 'Unauthorized access.');
        }

        if (!$invitation->document_path || !Storage::disk('public')->exists($invitation->document_path)) {
            return back()->with('error', 'Document not found.');
        }

        return Storage::disk('public')->download(
            $invitation->document_path,
            $invitation->document_name ?? 'invitation_document.pdf'
        );
    }

    /**
     * Accept invitation and create cooperation request
     */
    public function accept(Request $request, VendorInvitation $invitation)
    {
        $vendor = auth()->user()->vendor;

        if ($invitation->vendor_id !== $vendor->id) {
            abort(403);
        }

        if ($invitation->status !== 'pending') {
            return back()->with('error', 'This invitation has already been ' . $invitation->status);
        }

        $request->validate([
            'response_message' => 'nullable|string|max:1000',
            'additional_document' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        try {
            // 1. Buat Cooperation Request
            $cooperationRequest = CooperationRequest::create([
                'vendor_id' => $vendor->id,
                'judul_kerjasama' => $invitation->title, // Pakai title dari invitation
                'deskripsi' => $invitation->message, // Pakai message dari invitation
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            // 2. Copy dokumen dari invitation ke cooperation documents
            if ($invitation->document_path) {
                // Copy file ke folder baru
                $oldPath = $invitation->document_path;
                $newPath = 'cooperation_documents/' . basename($oldPath);
                
                Storage::disk('public')->copy($oldPath, $newPath);
                
                CooperationDocument::create([
                    'cooperation_request_id' => $cooperationRequest->id,
                    'nama_dokumen' => $invitation->document_name ?? 'Invitation Document',
                    'file_path' => $newPath,
                ]);
            }

            // 3. Upload dokumen tambahan dari vendor (jika ada)
            if ($request->hasFile('additional_document')) {
                $file = $request->file('additional_document');
                $path = $file->store('cooperation_documents', 'public');
                
                CooperationDocument::create([
                    'cooperation_request_id' => $cooperationRequest->id,
                    'nama_dokumen' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }

            // 4. Update invitation
            $invitation->update([
                'status' => 'accepted',
                'response_message' => $request->response_message,
                'responded_at' => now(),
                'cooperation_request_id' => $cooperationRequest->id,
            ]);

            // 5. Kirim email notifikasi ke staff
            try {
                Mail::to($invitation->sender->email)->send(new InvitationAcceptedMail($invitation, $cooperationRequest));
            } catch (\Exception $e) {
                \Log::error('Failed to send acceptance email: ' . $e->getMessage());
            }

            return redirect()
                ->route('vendor.cooperation.show', $cooperationRequest->id)
                ->with('success', 'Invitation accepted! A cooperation request has been created.');

        } catch (\Exception $e) {
            \Log::error('Error accepting invitation: ' . $e->getMessage());
            return back()->with('error', 'Failed to accept invitation: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, VendorInvitation $invitation)
    {
        $vendor = auth()->user()->vendor;

        if ($invitation->vendor_id !== $vendor->id) {
            abort(403);
        }

        if ($invitation->status !== 'pending') {
            return back()->with('error', 'This invitation has already been ' . $invitation->status);
        }

        $request->validate([
            'response_message' => 'nullable|string|max:1000',
        ]);

        $invitation->update([
            'status' => 'rejected',
            'response_message' => $request->response_message,
            'responded_at' => now(),
        ]);

        try {
            Mail::to($invitation->sender->email)->send(new InvitationRejectedMail($invitation));
        } catch (\Exception $e) {
            \Log::error('Failed to send rejection email: ' . $e->getMessage());
        }

        return redirect()
            ->route('vendor.invitations.show', $invitation)
            ->with('success', 'Invitation rejected.');
    }
}