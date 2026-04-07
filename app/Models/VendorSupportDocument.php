<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorSupportDocument extends Model
{
    protected $fillable = [
        'vendor_id',
        'name', 
        'type',
        'file_path',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'is_active',
        'archived_at',
        'archive_reason'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'archived_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    public function archive($reason = 'Vendor expired', $archivedBy = null)
    {
        $this->update([
            'archived_at' => now(),
            'archived_by' => $archivedBy ?? auth()->id(),
            'rejection_reason' => $reason,
            'status' => 'archived'
        ]);
    }

    public function isArchived()
    {
        return !is_null($this->archived_at);
    }

    public function activate()
    {
        $this->update([
            'is_active' => true,
            'archived_at' => null,
            'archive_reason' => null,
            'status' => 'approved'
        ]);
    }
}