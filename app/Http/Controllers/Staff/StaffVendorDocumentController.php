<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\VendorLegalDocument;
use App\Models\VendorSupportDocument;
use Illuminate\Support\Facades\Storage;

class StaffVendorDocumentController extends Controller
{

    public function viewLegal(VendorLegalDocument $document)
    {
        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Document not found.');
        }

        $filePath = Storage::disk('public')->path($document->file_path);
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
            'Content-Disposition' => 'inline; filename="' . ($document->type ?? 'legal_document') . '.' . $extension . '"'
        ]);
    }

    public function viewSupport(VendorSupportDocument $document)
    {
        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Document not found.');
        }

        $filePath = Storage::disk('public')->path($document->file_path);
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
            'Content-Disposition' => 'inline; filename="' . ($document->type ?? 'support_document') . '.' . $extension . '"'
        ]);
    }

    public function downloadLegal(VendorLegalDocument $document)
    {
        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Document not found.');
        }

        return Storage::disk('public')->download(
            $document->file_path,
            ($document->type ?? 'legal_document') . '.' . (pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'pdf')
        );
    }


    public function downloadSupport(VendorSupportDocument $document)
    {
        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Document not found.');
        }

        return Storage::disk('public')->download(
            $document->file_path,
            ($document->type ?? 'support_document') . '.' . (pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'pdf')
        );
    }


    public function approveLegal(VendorLegalDocument $document)
    {
        $document->update(['status' => 'approved']);
        return back()->with('success', 'Legal document berhasil di-approve.');
    }


    public function rejectLegal(VendorLegalDocument $document)
    {
        $document->update(['status' => 'rejected']);
        return back()->with('success', 'Legal document berhasil di-reject.');
    }


    public function approveSupport(VendorSupportDocument $document)
    {
        $document->update(['status' => 'approved']);
        return back()->with('success', 'Support document berhasil di-approve.');
    }


    public function rejectSupport(VendorSupportDocument $document)
    {
        $document->update(['status' => 'rejected']);
        return back()->with('success', 'Support document berhasil di-reject.');
    }
}