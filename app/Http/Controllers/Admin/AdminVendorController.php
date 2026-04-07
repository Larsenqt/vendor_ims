<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\VendorLegalDocument;
use App\Models\VendorSupportDocument;
use App\Models\ContactPerson;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Admin\AdminVendorController;

class AdminVendorController extends Controller
{
    /**
     * Display a listing of vendors
     */
    public function index(Request $request)
    {
        $query = Vendor::with(['user', 'contacts', 'legalDocuments', 'supportDocuments'])
            ->latest();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_perusahaan', 'like', '%' . $request->search . '%')
                    ->orWhere('npwp', 'like', '%' . $request->search . '%')
                    ->orWhere('kota', 'like', '%' . $request->search . '%');
            });
        }


        if ($request->status && $request->status !== 'all') {
            $query->where('status_verifikasi', $request->status);
        }

        $vendors = $query->paginate(10)->withQueryString();

        return view('admin.vendors.index', compact('vendors'));
    }


    public function show(Vendor $vendor)
    {
        $vendor->load(['user', 'contacts', 'legalDocuments', 'supportDocuments', 'cooperationRequests']);
        
        return view('admin.vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        $vendor->load(['user', 'contacts', 'legalDocuments', 'supportDocuments']);
        
        return view('admin.vendors.edit', compact('vendor'));
    }


    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([
            'nama_perusahaan'    => 'required|string|max:255',
            'company_type'       => 'required|string|max:50',
            'ownership_type'     => 'required|string|max:50',
            'alamat'             => 'required|string',
            'kota'               => 'required|string|max:255',
            'postal_code'        => 'required|string|max:20',
            'country'            => 'required|string|max:255',
            'fax'                => 'nullable|string|max:255',
            'npwp'               => 'required|string|max:255',
            'klasifikasi_vendor' => 'required|string|max:255',
            'vendor_status'      => 'required|in:active,expired',
            'expired_at'         => 'nullable|date',  
            'registration_date'  => 'nullable|date',
            'website'            => 'nullable|url|max:255',
            'status_verifikasi'  => 'required|in:draft,pending,approved,rejected',
            'email'              => 'required|email|max:255',
            'name'               => 'required|string|max:255',
            'vendor_rating'      => 'nullable|string|max:255',
        ]);

        if ($vendor->user) {
            $vendor->user->update([
                'name'  => $request->name,
                'email' => $request->email,
            ]);
        }

        $previousStatus = $vendor->vendor_status;
        $newStatus      = $request->vendor_status;
        $newExpiredAt   = $request->expired_at 
                            ? \Carbon\Carbon::parse($request->expired_at) 
                            : null;

        $isRenewal = $previousStatus === 'expired'
                    && $newStatus === 'active'
                    && $newExpiredAt
                    && $newExpiredAt->isFuture();

        $isExpiring = $newStatus === 'expired'
                    || ($newExpiredAt && $newExpiredAt->isPast());

        $vendor->update([
            'nama_perusahaan'    => $request->nama_perusahaan,
            'company_type'       => $request->company_type,
            'ownership_type'     => $request->ownership_type,
            'alamat'             => $request->alamat,
            'kota'               => $request->kota,
            'postal_code'        => $request->postal_code,
            'country'            => $request->country,
            'fax'                => $request->fax,
            'npwp'               => $request->npwp,
            'klasifikasi_vendor' => $request->klasifikasi_vendor,
            'website'            => $request->website,
            'vendor_rating'      => $request->vendor_rating,
            'expired_at'         => $request->expired_at,
            'registration_date'  => $request->registration_date,
            'status_verifikasi'  => $request->status_verifikasi,
            'vendor_status'      => $newStatus,
            'last_updated_profile' => now(), 
        ]);

        if ($isRenewal) {
            $vendor->update([
                'is_archived'    => false,
                'archived_at'    => null,
                'archived_reason'=> null,
            ]);
            $vendor->activateAllDocuments();

            return redirect()
                ->route('admin.vendors.show', $vendor)
                ->with('success', 'Vendor berhasil diperpanjang hingga ' . 
                    $newExpiredAt->format('d M Y'));
        }

        if ($isExpiring && !$vendor->is_archived) {
            $vendor->archiveAllDocuments('Expired by admin');

            return redirect()
                ->route('admin.vendors.show', $vendor)
                ->with('success', 'Vendor diupdate dan diarsipkan.');
        }

        return redirect()
            ->route('admin.vendors.show', $vendor)
            ->with('success', 'Data vendor berhasil diupdate.');
    }

    public function renew(Request $request, Vendor $vendor)
    {
        $request->validate([
            'expired_at' => 'required|date|after:today',
            'registration_date' => 'nullable|date',
        ]);
        
        $vendor->renew(
            $request->expired_at,
            $request->registration_date ?? now()
        );
        
        return redirect()
            ->route('admin.vendors.show', $vendor)
            ->with('success', 'Vendor registration renewed successfully until ' . 
                \Carbon\Carbon::parse($request->expired_at)->format('d M Y'));
    }
        public function destroy(Vendor $vendor)
    {
     
        foreach ($vendor->legalDocuments as $doc) {
            Storage::disk('public')->delete($doc->file_path);
            $doc->delete();
        }
        
        foreach ($vendor->supportDocuments as $doc) {
            Storage::disk('public')->delete($doc->file_path);
            $doc->delete();
        }


        $vendor->delete();

        return redirect()
            ->route('admin.vendors.index')
            ->with('success', 'Vendor deleted successfully.');
    }

    public function approveLegal(VendorLegalDocument $document)
    {
        $document->update(['status' => 'approved']);

        return back()->with('success', 'Legal document approved successfully.');
    }

    public function rejectLegal(VendorLegalDocument $document)
    {
        $document->update(['status' => 'rejected']);

        return back()->with('success', 'Legal document rejected successfully.');
    }


    public function approveSupport(VendorSupportDocument $document)
    {
        $document->update(['status' => 'approved']);

        return back()->with('success', 'Support document approved successfully.');
    }


    public function rejectSupport(VendorSupportDocument $document)
    {
        $document->update(['status' => 'rejected']);

        return back()->with('success', 'Support document rejected successfully.');
    }


    public function destroyLegal(VendorLegalDocument $document)
    {

        Storage::disk('public')->delete($document->file_path);
        
        $document->delete();

        return back()->with('success', 'Legal document deleted successfully.');
    }

    public function destroySupport(VendorSupportDocument $document)
    {

        Storage::disk('public')->delete($document->file_path);
        
        $document->delete();

        return back()->with('success', 'Support document deleted successfully.');
    }

    public function downloadLegal(VendorLegalDocument $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'File not found.');
        }

        return Storage::disk('public')->download(
            $document->file_path,
            $document->type . '_' . $document->id . '.pdf'
        );
    }

    public function downloadSupport(VendorSupportDocument $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'File not found.');
        }

        return Storage::disk('public')->download(
            $document->file_path,
            $document->type . '_' . $document->id . '.pdf'
        );
    }
}