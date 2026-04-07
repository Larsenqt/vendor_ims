<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorInvitation extends Model
{
    protected $fillable = [
        'vendor_id',
        'invited_by',
        'title',
        'message',
        'document_name',
        'document_path',
        'status',
        'response_message',
        'responded_at',
        'cooperation_request_id' 
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function cooperationRequest()
    {
        return $this->belongsTo(CooperationRequest::class);
    }
}