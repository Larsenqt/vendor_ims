<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Vendor\VendorProfileController;
use App\Http\Controllers\Vendor\VendorContactController;
use App\Http\Controllers\Staff\StaffVendorController;
use App\Http\Controllers\Staff\StaffVendorDocumentController;
use App\Http\Controllers\Vendor\CooperationRequestController;
use App\Http\Controllers\Staff\StaffCooperationController;
use App\Http\Controllers\Vendor\VendorDocumentController;
use App\Http\Controllers\Vendor\VendorAgreementController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AdminVerificationController;
use App\Http\Controllers\Admin\AdminPartnershipController;
use App\Http\Controllers\Admin\AdminVendorController;
use App\Http\Controllers\Staff\StaffInvitationController;
use App\Http\Controllers\Vendor\VendorInvitationController;
use App\Http\Controllers\Admin\AdminInvitationController;

/*Public*/
Route::get('/', fn () => view('welcome'));

/* Dashboard*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/* Role Dashboard*/
Route::middleware(['auth','role:admin'])
    ->get('/admin/dashboard', fn () => view('admin.dashboard'))
    ->name('admin.dashboard');

Route::middleware(['auth','role:staff'])
    ->get('/staff/dashboard', [StaffDashboardController::class, 'dashboard'])
    ->name('staff.dashboard');

Route::middleware(['auth','role:vendor'])
    ->get('/vendor/dashboard', [CooperationRequestController::class, 'dashboard'])
    ->name('vendor.dashboard');

/*Breeze Profile*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        

     // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // User Management
        Route::resource('users', AdminUserController::class);

        // Roles & Permissions
        Route::resource('roles', AdminRoleController::class);

        // Vendor Management (ganti dari verification ke vendors)
        Route::resource('vendors', AdminVendorController::class);

        // Partnership (Cooperation Requests)
        Route::resource('partnerships', AdminPartnershipController::class);
        
        // renew vendor
        Route::post('/vendors/{vendor}/renew', [AdminVendorController::class, 'renew'])
            ->name('vendors.renew');

        // Legal documents
        Route::post('/legal/{document}/approve', [AdminVendorController::class, 'approveLegal'])
            ->name('legal.approve');
        Route::post('/legal/{document}/reject', [AdminVendorController::class, 'rejectLegal'])
            ->name('legal.reject');
        Route::delete('/legal/{document}', [AdminVendorController::class, 'destroyLegal'])
            ->name('legal.destroy');
        Route::get('/legal/{document}/download', [AdminVendorController::class, 'downloadLegal'])
            ->name('legal.download');
        
        // Support documents
        Route::post('/support/{document}/approve', [AdminVendorController::class, 'approveSupport'])
            ->name('support.approve');
        Route::post('/support/{document}/reject', [AdminVendorController::class, 'rejectSupport'])
            ->name('support.reject');
        Route::delete('/support/{document}', [AdminVendorController::class, 'destroySupport'])
            ->name('support.destroy');
        Route::get('/support/{document}/download', [AdminVendorController::class, 'downloadSupport'])
            ->name('support.download');

        // Documents
        Route::get(
            'partnerships/{id}/download-request',
            [AdminPartnershipController::class, 'downloadRequest']
        )->name('partnership.download-request');

        Route::get(
            'documents/{id}/download',
            [AdminPartnershipController::class, 'downloadDocument']
        )->name('documents.download');

            // Invitation Management
        Route::resource('invitations', AdminInvitationController::class);
        
        // Additional invitation routes
        Route::post('/invitations/bulk-delete', [AdminInvitationController::class, 'bulkDestroy'])
            ->name('invitations.bulk-destroy');
        Route::get('/invitations/export', [AdminInvitationController::class, 'export'])
            ->name('invitations.export');
        Route::post('/invitations/{invitation}/force-status', [AdminInvitationController::class, 'forceStatus'])
            ->name('invitations.force-status');
        Route::get('/invitations/{invitation}/download-document', [AdminInvitationController::class, 'downloadDocument'])
            ->name('invitations.download-document');
    });


/*STAFF AREA*/
Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {
        
        // Vendor routes
        Route::get('/vendors', [StaffVendorController::class, 'index'])
            ->name('vendors.index');

        Route::get('/vendors/{vendor}', [StaffVendorController::class, 'show'])
            ->name('vendors.show');
            
        Route::post('/vendors/{vendor}/approve', [StaffVendorController::class, 'approve'])
            ->name('vendors.approve');
            
        Route::post('/vendors/{vendor}/reject', [StaffVendorController::class, 'reject'])
            ->name('vendors.reject');
            
        // Vendor document download (legal & support)
        Route::get('/vendors/legal-documents/{document}/view', [StaffVendorDocumentController::class, 'viewLegal'])
            ->name('vendors.legal.view');
        Route::get('/vendors/legal-documents/{document}/download', [StaffVendorDocumentController::class, 'downloadLegal'])
            ->name('vendors.legal.download');
        Route::get('/vendors/support-documents/{document}/view', [StaffVendorDocumentController::class, 'viewSupport'])
            ->name('vendors.support.view');
        Route::get('/vendors/support-documents/{document}/download', [StaffVendorDocumentController::class, 'downloadSupport'])
            ->name('vendors.support.download');

        // Vendor document approve/reject
        Route::post('/vendors/legal-documents/{document}/approve', [StaffVendorDocumentController::class, 'approveLegal'])
            ->name('vendors.legal.approve');
        Route::post('/vendors/legal-documents/{document}/reject', [StaffVendorDocumentController::class, 'rejectLegal'])
            ->name('vendors.legal.reject');
        Route::post('/vendors/support-documents/{document}/approve', [StaffVendorDocumentController::class, 'approveSupport'])
            ->name('vendors.support.approve');
        Route::post('/vendors/support-documents/{document}/reject', [StaffVendorDocumentController::class, 'rejectSupport'])
            ->name('vendors.support.reject');

        // Approval document
        Route::get('/vendors/{vendor}/download-approval', [StaffVendorController::class, 'downloadApprovalDocument'])
            ->name('vendors.download-approval');
        Route::get('/vendors/{vendor}/view-approval', [StaffVendorController::class, 'viewApprovalDocument'])
            ->name('vendors.view-approval');

        // Cooperation routes
        Route::get('/cooperation', [App\Http\Controllers\Staff\StaffCooperationController::class, 'index'])
            ->name('cooperation.index');

        Route::get('/cooperation/{id}', [App\Http\Controllers\Staff\StaffCooperationController::class, 'show'])
            ->name('cooperation.show');

        Route::post('/cooperation/{id}/approve', [App\Http\Controllers\Staff\StaffCooperationController::class, 'approve'])
            ->name('cooperation.approve');
            
        Route::post('/cooperation/{id}/reject', [App\Http\Controllers\Staff\StaffCooperationController::class, 'reject'])
            ->name('cooperation.reject');
            
        Route::get('/cooperation/{id}/download-request', [App\Http\Controllers\Staff\StaffCooperationController::class, 'downloadRequest'])
            ->name('request.download');
            
        Route::get('/document/{id}/download', [App\Http\Controllers\Staff\StaffCooperationController::class, 'downloadDocument'])
            ->name('document.download');

        Route::resource('invitations', StaffInvitationController::class)->except(['edit', 'update']);

        Route::get('/invitations/{invitation}/download-document', [StaffInvitationController::class, 'downloadDocument'])
            ->name('invitations.download-document');

        Route::get('/invitations/{invitation}/view-document', [StaffInvitationController::class, 'viewDocument'])
            ->name('invitations.view-document');

        Route::get('/cooperation/{id}/view-request', [StaffCooperationController::class, 'viewRequest'])
            ->name('request.view');
            
        Route::get('/document/{id}/view', [StaffCooperationController::class, 'viewDocument'])
            ->name('document.view');

        Route::get('/expiring-vendors', [StaffDashboardController::class, 'previewExpiringVendors'])
            ->name('expiring-vendors.preview');

        Route::post('/expiring-vendors/send', [StaffDashboardController::class, 'checkExpiringVendors'])
            ->name('expiring-vendors.send');
            
        Route::post('/expiring-vendors/{vendor}/send', [StaffDashboardController::class, 'sendVendorNotification'])
            ->name('expiring-vendors.send-one');

    });


/*VENDOR AREA*/
Route::middleware(['auth', 'role:vendor', 'check.vendor.expired'])
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {

        Route::get('/profile', [VendorProfileController::class, 'edit'])
            ->name('profile.edit');
        Route::post('/profile', [VendorProfileController::class, 'update'])
            ->name('profile.update');

        // Vendor contacts 
        Route::post('/contacts', [VendorContactController::class, 'store'])
            ->name('contacts.store');
        Route::delete('/contacts/{contact}', [VendorContactController::class, 'destroy'])
            ->name('contacts.destroy');

        Route::get('/cooperation', [CooperationRequestController::class, 'index'])
            ->name('cooperation.index');
            
        Route::get('/cooperation/create', [CooperationRequestController::class, 'create'])
            ->name('cooperation.create');
            
        Route::post('/cooperation', [CooperationRequestController::class, 'store'])
            ->name('cooperation.store');
            
        Route::get('/cooperation/{id}', [CooperationRequestController::class, 'show'])
            ->name('cooperation.show');

        // Vendor documents upload/delete 
        Route::post('/documents/legal', [VendorDocumentController::class, 'uploadLegal'])
            ->name('documents.legal.upload');
        Route::post('/documents/support', [VendorDocumentController::class, 'uploadSupport'])
            ->name('documents.support.upload');
        Route::delete('/documents/legal/{document}', [VendorDocumentController::class, 'deleteLegal'])
            ->name('documents.legal.delete');
        Route::delete('/documents/support/{document}', [VendorDocumentController::class, 'deleteSupport'])
            ->name('documents.support.delete');

        // Final submission
        Route::post('/submit-verification', [VendorProfileController::class, 'submitForVerification'])
            ->name('submit-verification');

        Route::get('/invitations', [VendorInvitationController::class, 'index'])
            ->name('invitations.index');
        Route::get('/invitations/{invitation}', [VendorInvitationController::class, 'show'])
            ->name('invitations.show');
        Route::post('/invitations/{invitation}/accept', [VendorInvitationController::class, 'accept'])
            ->name('invitations.accept');
        Route::post('/invitations/{invitation}/reject', [VendorInvitationController::class, 'reject'])
            ->name('invitations.reject');
            
        // Vendor document download & view
        Route::get('/invitations/{invitation}/download-document', [VendorInvitationController::class, 'downloadDocument'])
            ->name('invitations.download-document');
        Route::get('/invitations/{invitation}/view-document', [VendorInvitationController::class, 'viewDocument'])
            ->name('invitations.view-document');
    });


Route::get('/vendor/agreement/{id}/download',
    [VendorAgreementController::class, 'download']
)->name('vendor.agreement.download');

require __DIR__.'/auth.php';

Route::get('/staff/cooperation-request/{id}/download', 
    [\App\Http\Controllers\Staff\CooperationRequestController::class, 'downloadVendorFile']
)->name('staff.request.download');