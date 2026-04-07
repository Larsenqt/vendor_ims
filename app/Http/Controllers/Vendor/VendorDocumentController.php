<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorLegalDocument;
use App\Models\VendorSupportDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorDocumentController extends Controller
{

    public function index()
    {
        $vendor = auth()->user()->vendor;

        if (!$vendor) {
            abort(403, 'Vendor tidak ditemukan.');
        }

        $legalDocuments = $vendor->legalDocuments;
        $supportDocuments = $vendor->supportDocuments;

        return view('vendor.documents.index', compact(
            'legalDocuments',
            'supportDocuments'
        ));
    }
 
    public function uploadLegal(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'document_number' => 'nullable|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        $vendor = auth()->user()->vendor;

        if (!$vendor) {
            abort(403);
        }

        $path = $request->file('file')
            ->store('vendor/legal', 'public');

        VendorLegalDocument::create([
            'vendor_id' => $vendor->id,
            'type' => $request->type,
            'document_number' => $request->document_number,
            'file_path' => $path,
            'status' => 'pending'
        ]);

        return redirect()
            ->route('vendor.profile.edit', ['step' => 3])
            ->with('success', 'Dokumen legal berhasil diupload.');
    }

    public function uploadSupport(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        $vendor = auth()->user()->vendor;

        if (!$vendor) {
            abort(403);
        }

        $path = $request->file('file')
            ->store('vendor/support', 'public');

        VendorSupportDocument::create([
            'vendor_id' => $vendor->id,
            'type' => $request->type,
            'file_path' => $path,
            'status' => 'pending'
        ]);

        return redirect()
            ->route('vendor.profile.edit', ['step' => 4])
            ->with('success', 'Dokumen pendukung berhasil diupload.');
    }


    public function deleteLegal(VendorLegalDocument $document)
    {
        $this->authorizeOwner($document->vendor_id);

        Storage::disk('public')->delete($document->file_path);

        $document->delete();

        return redirect()
            ->route('vendor.profile.edit', ['step' => 3])
            ->with('success', 'Dokumen legal berhasil dihapus.');
    }


    public function deleteSupport(VendorSupportDocument $document)
    {
        $this->authorizeOwner($document->vendor_id);

        Storage::disk('public')->delete($document->file_path);

        $document->delete();

        return redirect()
            ->route('vendor.profile.edit', ['step' => 4])
            ->with('success', 'Dokumen pendukung berhasil dihapus.');
    }


    private function authorizeOwner($vendorId)
    {
        if (auth()->user()->vendor->id !== $vendorId) {
            abort(403, 'Tidak memiliki akses.');
        }
    }
}