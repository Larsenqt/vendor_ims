<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\CooperationRequest;
use Illuminate\Http\Request;

class CooperationRequestController extends Controller
{
    public function create()
    {
        $vendor = auth()->user()->vendor;

        $isVerified = $vendor && $vendor->status_verifikasi === 'approved';

        return view('vendor.cooperation.create', compact('vendor', 'isVerified'));
    }

    public function index()
    {
        $vendor = auth()->user()->vendor;

        $requests = CooperationRequest::with('documents')
            ->where('vendor_id', $vendor->id)
            ->latest()
            ->paginate(10);

        return view('vendor.cooperation.index', compact('requests'));
    }

    // TAMBAHKAN METHOD INI
    public function show($id)
    {
        $vendor = auth()->user()->vendor;

        $request = CooperationRequest::with(['documents', 'vendor'])
            ->where('vendor_id', $vendor->id)
            ->findOrFail($id);

        return view('vendor.cooperation.show', compact('request'));
    }

    public function store(Request $request)
    {
        $vendor = auth()->user()->vendor;

        if (!$vendor || $vendor->status_verifikasi !== 'approved') {
            return redirect()
                ->back()
                ->with('error', 'Profil vendor harus diverifikasi terlebih dahulu.');
        }

        $request->validate([
            'judul_kerjasama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'dokumen' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $file = $request->file('dokumen');
        $filePath = $file->store('request_documents', 'public');
        $originalName = $file->getClientOriginalName();

        CooperationRequest::create([
            'vendor_id' => $vendor->id,
            'judul_kerjasama' => $request->judul_kerjasama,
            'deskripsi' => $request->deskripsi,
            'request_file' => $filePath,
            'request_file_original_name' => $originalName,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function dashboard()
    {
        $vendor = auth()->user()->vendor;
        
        $requests = CooperationRequest::with('documents')
            ->where('vendor_id', $vendor->id)
            ->latest()
            ->paginate(10);
        
        // Cek status expired
        $isExpired = $vendor->vendor_status === 'expired' || 
                    ($vendor->expired_at && $vendor->expired_at->isPast());
        
        return view('vendor.dashboard', compact('requests', 'vendor', 'isExpired'));
    }
}