<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CooperationRequest;

class CooperationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'cooperation_request_id',
        'nama_dokumen',
        'file_path',
    ];

    public function cooperationRequest()
    {
        return $this->belongsTo(CooperationRequest::class);
    }
}
