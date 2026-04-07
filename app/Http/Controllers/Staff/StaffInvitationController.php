<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\VendorInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\VendorInvitationMail;

class StaffInvitationController extends Controller
{
    /**
     * Display a listing of invitations
     */
    public function index(Request $request)
    {
        $query = VendorInvitation::with(['vendor', 'sender'])
            ->latest();

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search by vendor name or title
        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                  ->orWhereHas('vendor', function ($vendor) use ($term) {
                      $vendor->where('nama_perusahaan', 'like', $term);
                  });
            });
        }

        $invitations = $query->paginate(10)->withQueryString();

        // Stats
        $stats = [
            'total' => VendorInvitation::count(),
            'pending' => VendorInvitation::where('status', 'pending')->count(),
            'accepted' => VendorInvitation::where('status', 'accepted')->count(),
            'rejected' => VendorInvitation::where('status', 'rejected')->count(),
        ];

        // Get vendors for create form
        $vendors = Vendor::where('status_verifikasi', 'approved')
            ->orderBy('nama_perusahaan')
            ->get(['id', 'nama_perusahaan']);

        return view('staff.invitations.index', compact('invitations', 'stats', 'vendors'));
    }

    /**
     * Show form to create invitation
     */
    public function create()
    {
        $vendors = Vendor::where('status_verifikasi', 'approved')
            ->orderBy('nama_perusahaan')
            ->get(['id', 'nama_perusahaan']);

        return view('staff.invitations.create', compact('vendors'));
    }

    /**
     * Store a new invitation
     */
    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'document' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120', // Max 5MB
        ]);

        $vendor = Vendor::with('user')->findOrFail($request->vendor_id);

        // Upload document if exists
        $documentPath = null;
        $documentName = null;
        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $documentName = $file->getClientOriginalName();
            $documentPath = $file->store('invitations', 'public');
        }

        // Create invitation
        $invitation = VendorInvitation::create([
            'vendor_id' => $request->vendor_id,
            'invited_by' => auth()->id(),
            'title' => $request->title,
            'message' => $request->message,
            'document_name' => $documentName,
            'document_path' => $documentPath,
            'status' => 'pending',
        ]);

        // Send email notification to vendor
        try {
            Mail::to($vendor->user->email)->send(new VendorInvitationMail($invitation));
        } catch (\Exception $e) {
            \Log::error('Failed to send invitation email: ' . $e->getMessage());
        }

        return redirect()
            ->route('staff.invitations.index')
            ->with('success', 'Invitation sent successfully to ' . $vendor->nama_perusahaan);
    }

    /**
     * Show invitation details
     */
    public function show(VendorInvitation $invitation)
    {
        $invitation->load(['vendor', 'sender']);
        return view('staff.invitations.show', compact('invitation'));
    }

    /**
     * View document in browser (for staff)
     */
    public function viewDocument(VendorInvitation $invitation)
    {
        // Staff can view any invitation document
        if (!$invitation->document_path || !Storage::disk('public')->exists($invitation->document_path)) {
            return back()->with('error', 'Document not found.');
        }

        $filePath = Storage::disk('public')->path($invitation->document_path);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        
        // Set appropriate content type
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
     * Download invitation document (for staff)
     */
    public function downloadDocument(VendorInvitation $invitation)
    {
        // Staff can download any invitation document
        if (!$invitation->document_path || !Storage::disk('public')->exists($invitation->document_path)) {
            return back()->with('error', 'Document not found.');
        }

        return Storage::disk('public')->download(
            $invitation->document_path,
            $invitation->document_name ?? 'invitation_document.pdf'
        );
    }

    /**
     * Cancel/delete invitation (only if pending)
     */
    public function destroy(VendorInvitation $invitation)
    {
        if ($invitation->status !== 'pending') {
            return back()->with('error', 'Only pending invitations can be deleted.');
        }

        // Delete document if exists
        if ($invitation->document_path) {
            Storage::disk('public')->delete($invitation->document_path);
        }

        $invitation->delete();

        return redirect()
            ->route('staff.invitations.index')
            ->with('success', 'Invitation cancelled successfully.');
    }
}