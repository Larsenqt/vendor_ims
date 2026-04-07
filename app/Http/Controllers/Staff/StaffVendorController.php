<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;  
use App\Mail\VendorApprovedMail;       
use App\Mail\VendorRejectedMail; 

class StaffVendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::with(['user']);

        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(function ($q) use ($term) {
                $q->where('nama_perusahaan', 'like', $term)
                  ->orWhere('alamat', 'like', $term)
                  ->orWhere('kota', 'like', $term)
                  ->orWhere('npwp', 'like', $term)
                  ->orWhere('postal_code', 'like', $term)
                  ->orWhere('company_type', 'like', $term)
                  ->orWhere('ownership_type', 'like', $term);
            });
        }

        // FILTER STATUS
        if ($request->filled('status') && $request->status !== 'all') {
            if (in_array($request->status, ['pending', 'approved', 'rejected'])) {
                $query->where('status_verifikasi', $request->status);
            }
        }

        $vendors = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $pendingCount = Vendor::where('status_verifikasi', 'pending')->count();
        $approvedCount = Vendor::where('status_verifikasi', 'approved')->count();
        $rejectedCount = Vendor::where('status_verifikasi', 'rejected')->count();

        return view('staff.vendors.index', compact(
            'vendors',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    public function show(Vendor $vendor)
    {
        $vendor->load(['user', 'contacts', 'legalDocuments', 'supportDocuments']);
        return view('staff.vendors.show', compact('vendor'));
    }

    public function approve(Request $request, Vendor $vendor)
    {
        $request->validate([
            'approved_document' => 'required|file|mimes:pdf,doc,docx|max:5120', 
        ]);

        try {
            $file = $request->file('approved_document');
            $path = $file->store('vendor-approvals', 'public');

            $vendor->update([
                'status_verifikasi' => 'approved',
                'expired_at' => now()->addYears(2),
                'registration_date' => now(),
                'approved_document' => $path,
                'rejection_reason' => null, 
            ]);

            if ($vendor->user && $vendor->user->email) {
                try {
                    Mail::to($vendor->user->email)->send(new VendorApprovedMail($vendor));
                    \Log::info('Vendor approval email sent to: ' . $vendor->user->email);
                } catch (\Exception $e) {
                    \Log::error('Failed to send vendor approval email: ' . $e->getMessage());
                }
            }

            return back()->with('success', 'Vendor berhasil di-approve dan dokumen approval telah disimpan. Email notifikasi telah dikirim ke vendor.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal meng-approve vendor: ' . $e->getMessage());
        }
    }


    public function reject(Request $request, Vendor $vendor)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:1000',
        ], [
            'rejection_reason.required' => 'Alasan penolakan harus diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 10 karakter.',
        ]);

        try {
            $vendor->update([
                'status_verifikasi' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'approved_document' => null, 
            ]);

            if ($vendor->user && $vendor->user->email) {
                try {
                    Mail::to($vendor->user->email)->send(new VendorRejectedMail($vendor));
                    \Log::info('Vendor rejection email sent to: ' . $vendor->user->email);
                } catch (\Exception $e) {
                    \Log::error('Failed to send vendor rejection email: ' . $e->getMessage());
                }
            }

            return back()->with('success', 'Vendor berhasil di-reject dengan alasan yang telah diberikan. Email notifikasi telah dikirim ke vendor.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak vendor: ' . $e->getMessage());
        }
    }



    public function downloadApprovalDocument(Vendor $vendor)
    {
        if (!$vendor->approved_document || !Storage::disk('public')->exists($vendor->approved_document)) {
            return back()->with('error', 'Dokumen approval tidak ditemukan.');
        }

        return Storage::disk('public')->download(
            $vendor->approved_document,
            'approval_' . $vendor->nama_perusahaan . '.pdf'
        );
    }

    public function viewApprovalDocument(Vendor $vendor)
    {
        if (!$vendor->approved_document || !Storage::disk('public')->exists($vendor->approved_document)) {
            return back()->with('error', 'Dokumen approval tidak ditemukan.');
        }

        return response()->file(storage_path('app/public/' . $vendor->approved_document));
    }
     
}