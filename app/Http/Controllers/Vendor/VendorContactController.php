<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorContact;
use Illuminate\Http\Request;

class VendorContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_kontak' => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'nomor_hp'   => 'required|string|max:50',
            'jabatan'    => 'nullable|string|max:255',
        ]);

        $vendor = auth()->user()->vendor;

        if (!$vendor) {
            abort(403, 'Vendor tidak ditemukan.');
        }

        VendorContact::create([
            'vendor_id'   => $vendor->id,
            'nama_kontak' => $request->nama_kontak,
            'email'       => $request->email,
            'nomor_hp'    => $request->nomor_hp,
            'jabatan'     => $request->jabatan,
        ]);

        return redirect()
            ->route('vendor.profile.edit', ['step' => 2])
            ->with('success', 'Contact person berhasil ditambahkan.');
    }

    public function destroy(VendorContact $contact)
    {
        $vendor = auth()->user()->vendor;

        if (!$vendor || $contact->vendor_id !== $vendor->id) {
            abort(403, 'Tidak memiliki akses.');
        }

        $contact->delete();

        return redirect()
            ->route('vendor.profile.edit', ['step' => 2])
            ->with('success', 'Contact person berhasil dihapus.');
    }
}

