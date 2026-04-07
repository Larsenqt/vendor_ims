<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;

class AdminVerificationController extends Controller
{
    public function index()
    {
        $vendors = Vendor::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.verification.index', compact('vendors'));
    }

    public function show(Vendor $verification)
    {
        return view('admin.verification.show', compact('verification'));
    }

    public function update(Vendor $verification)
    {
        $verification->update([
            'status_verifikasi'=>'approved'
        ]);

        return back()->with('success','Vendor approved');
    }

    public function destroy(Vendor $verification)
    {
        $verification->delete();

        return back()->with('success','Vendor deleted');
    }
}