<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vendor;
use App\Models\CooperationRequest;
use App\Models\VendorInvitation;
use App\Models\VendorDocument;

class AdminDashboardController extends Controller
{
    public function index()
    {

        $totalUsers = User::count();
        $totalVendors = Vendor::count();
        $pendingVendors = Vendor::where('status_verifikasi', 'pending')->count();
        $totalPartnerships = CooperationRequest::count();
    
        $totalInvitations = VendorInvitation::count();
        $pendingInvitations = VendorInvitation::where('status', 'pending')->count();
        $acceptedInvitations = VendorInvitation::where('status', 'accepted')->count();
        $rejectedInvitations = VendorInvitation::where('status', 'rejected')->count();
        $invitationsWithDocs = VendorInvitation::whereNotNull('document_path')->count();
        
        $pendingPartnerships = CooperationRequest::where('status', 'pending')->count();
        $approvedPartnerships = CooperationRequest::where('status', 'approved')->count();
        $rejectedPartnerships = CooperationRequest::where('status', 'rejected')->count();

        $recentPartnerships = CooperationRequest::with('vendor')
            ->latest()
            ->limit(5)
            ->get();
            
        $recentInvitations = VendorInvitation::with(['vendor', 'sender'])
            ->latest()
            ->limit(5)
            ->get();
        


        return view('admin.dashboard', compact(
            'totalUsers',
            'totalVendors',
            'pendingVendors',
            'totalPartnerships',
            'totalInvitations',
            'pendingInvitations',
            'acceptedInvitations',
            'rejectedInvitations',
            'invitationsWithDocs',
            'pendingPartnerships',
            'approvedPartnerships',
            'rejectedPartnerships',
            'recentPartnerships',
            'recentInvitations'
        ));
    }
}