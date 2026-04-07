<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\VendorContact;
use App\Models\CooperationRequest;
use App\Models\VendorLegalDocument;
use App\Models\VendorSupportDocument;
use Carbon\Carbon;

class Vendor extends Model
{
    use HasFactory;

    protected $table = 'vendors';

    protected $fillable = [
        'user_id',
        'nama_perusahaan',
        'alamat',
        'kota',
        'country',
        'fax',
        'npwp',
        'klasifikasi_vendor',
        'website',
        'postal_code',
        'company_type',
        'ownership_type',
        'approved_document',  
        'rejection_reason',   
        'verified_at',    
        'status_verifikasi',
        'vendor_status',
        'vendor_rating',
        'registration_date',
        'expired_at',
        'last_updated_profile',
        'last_notification_sent',
        'is_archived',  
        'archived_at',  
        'archived_reason', 
    ];

    protected $attributes = [
        'status_verifikasi' => 'pending',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'registration_date' => 'datetime',
        'updated_at' => 'datetime',
        'expired_at'=>'datetime',
        'verified_at' => 'datetime',
        'archived_at' => 'datetime',
        'is_archived' => 'boolean',
        'last_notification_sent' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contacts()
    {
        return $this->hasMany(VendorContact::class);
    }

    public function cooperationRequests()
    {
        return $this->hasMany(CooperationRequest::class);
    }

    public function legalDocuments()
    {
        return $this->hasMany(VendorLegalDocument::class);
    }

    public function supportDocuments()
    {
        return $this->hasMany(VendorSupportDocument::class);
    }

    public function invitations()
    {
        return $this->hasMany(VendorInvitation::class);
    }

    public function isExpired(): bool
    {
        return $this->expired_at && 
            $this->expired_at->isPast() && 
            $this->status_verifikasi === 'approved' &&
            !$this->is_archived;
    }

    public function scopeActive($query)
    {
        return $query->where('vendor_status', 'active')
                    ->where('status_verifikasi', 'approved')
                    ->where('is_archived', false)
                    ->where(function($q) {
                        $q->whereNull('expired_at')
                        ->orWhere('expired_at', '>', now());
                    });
    }

    public function needsRenewal(): bool
    {
        if (!$this->expired_at) {
            return false;
        }
        
        $thirtyDaysBefore = Carbon::now()->addDays(30);
        return $this->expired_at->lessThanOrEqualTo($thirtyDaysBefore) && !$this->isExpired();
    }

        public function canRenew(): bool
    {
        return $this->vendor_status === 'expired' || 
            ($this->expired_at && $this->expired_at->isPast());
    }

    public function renew($newExpiredDate, $newRegistrationDate = null)
    {
        $this->update([
            'expired_at' => $newExpiredDate,
            'registration_date' => $newRegistrationDate ?? now(),
            'vendor_status' => 'active',
            'status_verifikasi' => 'draft',  
            'is_archived' => false,
            'archived_at' => null,
            'archived_reason' => null,
        ]);
        
        return $this;
    }

    public function scopeExpired($query)
    {
        return $query->where(function($q) {
                        $q->where('vendor_status', 'expired')
                        ->orWhere('expired_at', '<', now());
                    })
                    ->where('is_archived', false)
                    ->where('status_verifikasi', '!=', 'pending');
    }


    public function scopeWillExpire($query)
    {
        return $query->where('status_verifikasi', 'approved')
                    ->where('expired_at', '>', now())  
                    ->where('expired_at', '<=', now()->addDays(30))
                    ->where('is_archived', false);     
    }

    public function archiveAllDocuments($reason = 'Vendor expired')
    {
        foreach ($this->legalDocuments as $doc) {
            $doc->archive($reason);
        }

        foreach ($this->supportDocuments as $doc) {
            $doc->archive($reason);
        }

        $this->update([
            'is_archived' => true,
            'archived_at' => now(),
            'archived_reason' => $reason,
            'vendor_status' => 'expired',
            'status_verifikasi' => 'pending'
        ]);
    }

    public function activateAllDocuments()
    {
        foreach ($this->legalDocuments as $doc) {
            $doc->activate();
        }

        foreach ($this->supportDocuments as $doc) {
            $doc->activate();
        }
    }
}