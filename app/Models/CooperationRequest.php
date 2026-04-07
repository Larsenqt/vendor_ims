<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vendor;
use App\Models\CooperationDocument;
use App\Models\User;

class CooperationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'judul_kerjasama',
        'deskripsi',
        'status',
        'agreement_file',
        'submitted_at',
        'approved_by',
        'rejection_reason',
        'approved_at',
        'request_file',
        'request_file_original_name',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at'  => 'datetime',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function documents()
    {
        return $this->hasMany(CooperationDocument::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
