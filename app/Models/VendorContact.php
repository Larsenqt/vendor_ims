<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorContact extends Model
{
    use HasFactory;

    protected $table = 'vendor_contacts';

    protected $fillable = [

        'vendor_id',
        'nama_kontak',
        'email',
        'nomor_hp',
        'jabatan',

    ];


    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

}