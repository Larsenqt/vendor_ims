<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorLegalDocument;
use App\Models\VendorSupportDocument;
use Illuminate\Support\Facades\Storage;

class AdminDocumentController extends Controller
{
    public function downloadLegal(VendorLegalDocument $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download(
            $document->file_path,
            $document->name ?? 'legal_document.pdf'
        );
    }

    public function downloadSupport(VendorSupportDocument $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download(
            $document->file_path,
            $document->name ?? 'support_document.pdf'
        );
    }

    public function approveLegal(VendorLegalDocument $document)
    {
        $document->update([
            'status' => 'approved',
            'verified_at' => now(),
            'verified_by' => auth()->id()
        ]);

        return back()->with('success', 'Legal document berhasil di-approve.');
    }

    public function rejectLegal(Request $request, VendorLegalDocument $document)
    {
        $request->validate(['reason' => 'required|string']);

        $document->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
            'verified_at' => now(),
            'verified_by' => auth()->id()
        ]);

        return back()->with('success', 'Legal document berhasil di-reject.');
    }

    public function approveSupport(VendorSupportDocument $document)
    {
        $document->update([
            'status' => 'approved',
            'verified_at' => now(),
            'verified_by' => auth()->id()
        ]);

        return back()->with('success', 'Support document berhasil di-approve.');
    }

    public function rejectSupport(Request $request, VendorSupportDocument $document)
    {
        $request->validate(['reason' => 'required|string']);

        $document->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
            'verified_at' => now(),
            'verified_by' => auth()->id()
        ]);

        return back()->with('success', 'Support document berhasil di-reject.');
    }
}