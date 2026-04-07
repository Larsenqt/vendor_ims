<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CooperationRequest;
use App\Models\CooperationDocument;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use App\Mail\CooperationApprovedMail;
use App\Mail\CooperationRejectedMail;

class StaffCooperationController extends Controller
{
    public function index(Request $request)
    {
        $query = CooperationRequest::with(['vendor', 'documents', 'vendor.user'])
            ->latest();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul_kerjasama', 'like', '%' . $request->search . '%')
                ->orWhereHas('vendor', function ($vendor) use ($request) {
                    $vendor->where('nama_perusahaan', 'like', '%' . $request->search . '%');
                });
            });
        }

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $requests = $query->paginate(10)->withQueryString();

        $totalCount = CooperationRequest::count();
        $pendingCount = CooperationRequest::where('status', 'pending')->count();
        $approvedCount = CooperationRequest::where('status', 'approved')->count();
        $rejectedCount = CooperationRequest::where('status', 'rejected')->count();

        return view('staff.cooperation.index', compact(
            'requests',
            'totalCount',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    public function approve(Request $request, $id)
    {
        Log::info('=== APPROVE PROCESS STARTED ===', ['id' => $id]);
        
        try {
            $cooperation = CooperationRequest::with(['vendor', 'vendor.user'])->findOrFail($id);
            
            Log::info('Cooperation data loaded', [
                'cooperation_id' => $cooperation->id,
                'vendor_name' => $cooperation->vendor->nama_perusahaan ?? 'NULL',
                'vendor_email_from_user' => $cooperation->vendor->user->email ?? 'NULL',
                'vendor_email_direct' => $cooperation->vendor->email ?? 'NULL'
            ]);

            $request->validate([
                'dokumen' => 'required|file|mimes:pdf,doc,docx|max:2048'
            ]);

            $file = $request->file('dokumen');
            $path = $file->store('approval_documents', 'public');
            Log::info('Document uploaded', ['path' => $path]);

            CooperationDocument::create([
                'cooperation_request_id' => $cooperation->id,
                'nama_dokumen' => 'Dokumen Persetujuan',
                'file_path' => $path,
            ]);

            $cooperation->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);
            Log::info('Cooperation approved', ['id' => $cooperation->id]);

            return $this->sendApprovalEmail($cooperation);
            
        } catch (\Exception $e) {
            Log::error('Error in approve process: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Gagal menyetujui kerja sama: ' . $e->getMessage());
        }
    }

    public function viewRequest($id)
    {
        $cooperation = CooperationRequest::findOrFail($id);
        
        if (!$cooperation->request_file) {
            return back()->with('error', 'Dokumen tidak ditemukan.');
        }

        $path = storage_path('app/public/' . $cooperation->request_file);
        
        if (!file_exists($path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $contentTypes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        $contentType = $contentTypes[$extension] ?? 'application/octet-stream';
        $filename = $cooperation->request_file_original_name ?? basename($cooperation->request_file);

        return response()->file($path, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }


    public function viewDocument($id)
    {
        $document = CooperationDocument::findOrFail($id);
        
        $path = storage_path('app/public/' . $document->file_path);
        
        if (!file_exists($path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $contentTypes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        $contentType = $contentTypes[$extension] ?? 'application/octet-stream';

        return response()->file($path, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="' . $document->nama_dokumen . '"'
        ]);
    }

    private function sendApprovalEmail($cooperation)
    {
        try {

            $email = null;
            $emailSource = '';
            
            if ($cooperation->vendor && $cooperation->vendor->user && $cooperation->vendor->user->email) {
                $email = $cooperation->vendor->user->email;
                $emailSource = 'user_relation';
            } elseif ($cooperation->vendor && $cooperation->vendor->email) {
                $email = $cooperation->vendor->email;
                $emailSource = 'vendor_direct';
            }
            
            Log::info('Email check', [
                'email' => $email,
                'source' => $emailSource,
                'has_vendor' => $cooperation->vendor ? 'yes' : 'no',
                'has_user' => ($cooperation->vendor && $cooperation->vendor->user) ? 'yes' : 'no'
            ]);
            
            if (!$email) {
                Log::error('No email found for vendor');
                return back()->with('warning', 'Kerja sama disetujui tetapi email vendor tidak ditemukan.');
            }
            

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Log::error('Invalid email format', ['email' => $email]);
                return back()->with('warning', 'Kerja sama disetujui tetapi format email tidak valid.');
            }
            
            Log::info('Attempting to send approval email', [
                'to' => $email,
                'mail_driver' => config('mail.default'),
                'mail_host' => config('mail.mailers.smtp.host')
            ]);
            
            Mail::to($email)->send(new CooperationApprovedMail($cooperation));
            
            Log::info('Approval email sent successfully');
            return back()->with('success', 'Kerja sama disetujui dan email notifikasi telah dikirim ke vendor.');
            
        } catch (\Exception $e) {
            Log::error('Failed to send approval email: ' . $e->getMessage(), [
                'error_class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('warning', 'Kerja sama disetujui tetapi email notifikasi gagal dikirim. Error: ' . $e->getMessage());
        }
    }

    /**
     * Reject a cooperation request
     */
    public function reject(Request $request, $id)
    {
        Log::info('=== REJECT PROCESS STARTED ===', ['id' => $id, 'time' => now()->toDateTimeString()]);
        
        try {
            $request->validate([
                'rejection_reason' => 'required|string|min:5|max:500',
            ], [
                'rejection_reason.required' => 'Alasan penolakan harus diisi.',
                'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
                'rejection_reason.max' => 'Alasan penolakan maksimal 500 karakter.',
            ]);

            Log::info('Validation passed', ['reason' => $request->rejection_reason]);

            // Load data dengan semua relasi
            $cooperation = CooperationRequest::with(['vendor', 'vendor.user'])->find($id);
            
            if (!$cooperation) {
                Log::error('Cooperation not found', ['id' => $id]);
                return back()->with('error', 'Data kerja sama tidak ditemukan.');
            }
            
            Log::info('Cooperation found', [
                'cooperation_id' => $cooperation->id,
                'vendor_id' => $cooperation->vendor->id ?? 'NULL',
                'vendor_name' => $cooperation->vendor->nama_perusahaan ?? 'NULL',
                'vendor_email_from_user' => $cooperation->vendor->user->email ?? 'NULL',
                'vendor_email_direct' => $cooperation->vendor->email ?? 'NULL',
                'has_user' => $cooperation->vendor && $cooperation->vendor->user ? 'YES' : 'NO'
            ]);

            // Update cooperation status
            $cooperation->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);
            
            Log::info('Cooperation status updated to rejected', ['id' => $cooperation->id]);

            // Kirim email
            return $this->sendRejectionEmail($cooperation, $request->rejection_reason);
            
        } catch (\Exception $e) {
            Log::error('Error in reject process: ' . $e->getMessage(), [
                'error_class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Gagal menolak pengajuan: ' . $e->getMessage());
        }
    }

    /**
     * Send rejection email
     */
    private function sendRejectionEmail($cooperation, $rejectionReason)
    {
        try {
            // Log konfigurasi mail untuk debug
            Log::info('Mail configuration', [
                'default' => config('mail.default'),
                'smtp_host' => config('mail.mailers.smtp.host'),
                'smtp_port' => config('mail.mailers.smtp.port'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name')
            ]);

            // Coba dapatkan email dari berbagai sumber
            $email = null;
            $emailSource = '';
            
            if ($cooperation->vendor && $cooperation->vendor->user && $cooperation->vendor->user->email) {
                $email = $cooperation->vendor->user->email;
                $emailSource = 'user_relation';
                Log::info('Email found from user relation', ['email' => $email]);
            } elseif ($cooperation->vendor && $cooperation->vendor->email) {
                $email = $cooperation->vendor->email;
                $emailSource = 'vendor_direct';
                Log::info('Email found from vendor direct', ['email' => $email]);
            } else {
                Log::error('No email source available', [
                    'vendor_exists' => $cooperation->vendor ? 'yes' : 'no',
                    'user_exists' => ($cooperation->vendor && $cooperation->vendor->user) ? 'yes' : 'no'
                ]);
            }
            
            if (!$email) {
                Log::error('No email found for vendor');
                
                // Dump data vendor untuk debugging
                if ($cooperation->vendor) {
                    Log::info('Vendor data dump', [
                        'vendor_attributes' => $cooperation->vendor->getAttributes(),
                        'user_relation_exists' => $cooperation->vendor->relationLoaded('user') ? 'yes' : 'no'
                    ]);
                    
                    if ($cooperation->vendor->user) {
                        Log::info('User data dump', [
                            'user_attributes' => $cooperation->vendor->user->getAttributes()
                        ]);
                    }
                }
                
                return back()->with('warning', 'Pengajuan ditolak tetapi email vendor tidak ditemukan.');
            }
            
            // Validasi format email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Log::error('Invalid email format', ['email' => $email]);
                return back()->with('warning', 'Pengajuan ditolak tetapi format email tidak valid.');
            }
            
            Log::info('Attempting to send rejection email', [
                'to' => $email,
                'cooperation_id' => $cooperation->id
            ]);
            
            // Buat instance mail
            $mail = new CooperationRejectedMail($cooperation, $rejectionReason);
            
            // Kirim email
            Mail::to($email)->send($mail);
            
            Log::info('Rejection email sent successfully', ['to' => $email]);
            
            return back()->with('success', 'Pengajuan ditolak dan email notifikasi telah dikirim ke vendor.');
            
        } catch (\Exception $e) {
            Log::error('Failed to send rejection email: ' . $e->getMessage(), [
                'error_class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('warning', 'Pengajuan ditolak tetapi email notifikasi gagal dikirim. Error: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $cooperation = CooperationRequest::with(['vendor.user', 'documents', 'approver'])
            ->findOrFail($id);

        return view('staff.cooperation.show', compact('cooperation'));
    }

    /**
     * Download vendor request document
     */
    public function downloadRequest($id)
    {
        $cooperation = CooperationRequest::findOrFail($id);
        
        if (!$cooperation->request_file) {
            return back()->with('error', 'Dokumen tidak ditemukan.');
        }

        $path = storage_path('app/public/' . $cooperation->request_file);
        $downloadName = $cooperation->request_file_original_name
            ?? basename($cooperation->request_file)
            ?? 'vendor_document_' . $cooperation->id . '.' . pathinfo($cooperation->request_file, PATHINFO_EXTENSION);

        return response()->download($path, $downloadName);
    }

    /**
     * Download approval document
     */
    public function downloadDocument($id)
    {
        $document = CooperationDocument::findOrFail($id);
        
        $path = storage_path('app/public/' . $document->file_path);
        $ext = pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'pdf';
        $downloadName = $document->nama_dokumen . '.' . $ext;

        return response()->download($path, $downloadName);
    }

    /**
     * Get statistics for dashboard
     */
    public function getStats()
    {
        return [
            'total' => CooperationRequest::count(),
            'pending' => CooperationRequest::where('status', 'pending')->count(),
            'approved' => CooperationRequest::where('status', 'approved')->count(),
            'rejected' => CooperationRequest::where('status', 'rejected')->count(),
        ];
    }
}

// View Composer for sidebar
View::composer('layouts.admin-sidebar', function ($view) {
    if (auth()->check() && auth()->user()->role === 'staff') {
        $view->with('pendingVendorsCount', Vendor::where('status_verifikasi', 'SUBMITTED')->count());
        $view->with('pendingRequestsCount', CooperationRequest::where('status', 'pending')->count());
    }
});