<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\CooperationDocument;
use Illuminate\Support\Facades\Storage;

class VendorAgreementController extends Controller
{
    public function download($id)
    {
        $doc = CooperationDocument::findOrFail($id);

        return Storage::disk('public')->download($doc->file_path);
    }
}
