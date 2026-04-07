<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CooperationRequest;
use Illuminate\Support\Facades\Storage;

class CooperationRequestController extends Controller
{
    public function downloadVendorFile($id)
    {
        $requestData = CooperationRequest::findOrFail($id);

        if (!$requestData->request_file) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->download($requestData->request_file);
    }
}
