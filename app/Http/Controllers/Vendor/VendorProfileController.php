<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorProfileController extends Controller
{

public function edit()
    {
        $user = auth()->user();
        $vendor = $user->vendor;

        if (!$vendor) {
            $vendor = Vendor::create([
                'user_id' => $user->id,
                'status_verifikasi' => 'draft',
            ]);
        }

        $isExpired = $vendor->vendor_status === 'expired' || 
                    ($vendor->expired_at && $vendor->expired_at->isPast());

        if ($isExpired) {
            return redirect()
                ->route('vendor.dashboard')
                ->with('error', 'Your vendor registration has expired. Please contact administrator.');
        }

        $canEditProfile = in_array($vendor->status_verifikasi, ['draft', 'rejected']);
        
        $canUploadDocuments = $vendor->status_verifikasi !== 'approved';
        
        $canDeleteDocuments = $vendor->status_verifikasi !== 'approved';

        $vendor->load([
            'contacts',
            'legalDocuments' => function($q) {
                $q->whereNull('archived_at')
                ->where('is_active', true);
            },
            'supportDocuments' => function($q) {
                $q->whereNull('archived_at')
                ->where('is_active', true);
            }
        ]);

        return view('vendor.profile.edit', compact('vendor', 'isExpired', 'canEditProfile', 'canUploadDocuments', 'canDeleteDocuments'));
    }

    public function update(Request $request)
    {
        $vendor = auth()->user()->vendor;

        if (!$vendor) {
            abort(403, 'Vendor tidak ditemukan.');
        }

        // Cek apakah profile bisa diedit (hanya draft atau rejected)
        if (!in_array($vendor->status_verifikasi, ['draft', 'rejected'])) {
            return back()->with('error', 'Company profile cannot be edited because status is ' . strtoupper($vendor->status_verifikasi) . '.');
        }

        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'company_type' => 'required|string|max:255',
            'company_type_other' => 'nullable|string|max:255|required_if:company_type,Lainnya',
            'ownership_type' => 'required|string|max:50',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'fax' => 'nullable|string|max:255',
            'npwp' => 'required|string|max:255',
            'klasifikasi_vendor' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
        ]);

        $finalCompanyType = $request->company_type;
        if ($request->company_type === 'Lainnya' && $request->company_type_other) {
            $finalCompanyType = $request->company_type_other;
        }

        $vendor->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'company_type' => $finalCompanyType,
            'ownership_type' => $request->ownership_type,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'postal_code' => $request->postal_code,
            'country' => $request->country,
            'fax' => $request->fax,
            'npwp' => $request->npwp,
            'klasifikasi_vendor' => $request->klasifikasi_vendor,
            'website' => $request->website,
        ]);

        return redirect()
            ->route('vendor.profile.edit', ['step' => 2])
            ->with('success', 'Company profile saved. Please add contact person and documents.');
    }

    public function submitForVerification()
    {
        $vendor = auth()->user()->vendor;

        if ($vendor->status_verifikasi === 'approved') {
            return redirect()
                ->route('vendor.dashboard')
                ->with('info', 'Vendor Anda sudah terverifikasi.');
        }

        $errors = [];

        if (!$vendor->nama_perusahaan || !$vendor->npwp) {
            $errors[] = 'Company profile is incomplete.';
        }

        if ($vendor->contacts->isEmpty()) {
            $errors[] = 'At least one contact person is required.';
        }

        $requiredLegal = ['npwp', 'nib', 'siup'];
        $uploadedLegal = $vendor->legalDocuments->pluck('type')->toArray();
        
        foreach ($requiredLegal as $req) {
            if (!in_array($req, $uploadedLegal)) {
                $errors[] = "Required document $req is missing.";
            }
        }

        if (!empty($errors)) {
            return back()->withErrors(['verification' => $errors]);
        }

        $vendor->update([
            'status_verifikasi' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'Your profile has been submitted for verification. You will be notified via email once verified.');
    }
}
