<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Vendor;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_number',
        'name',
        'email',
        'password',
        'role',
        'tanggal_lahir',
        'tempat_lahir',
        'alamat',
        'kota',
        'country',
        'nomor_hp',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'tanggal_lahir'     => 'date',
            'password'          => 'hashed',
        ];
    }

    /* =======================
     | RELATIONSHIPS
     |=======================*/

    /**
     * Relasi ke data perusahaan vendor
     * (hanya untuk role vendor)
     */
    public function vendor()
    {
        return $this->hasOne(Vendor::class);
    }

    /**
     * Relasi ke pengajuan kerja sama
     * yang di-approve oleh staff/admin
     */
    public function approvedRequests()
    {
        return $this->hasMany(CooperationRequest::class, 'approved_by');
    }

    /* =======================
     | HELPER METHODS
     |=======================*/

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isVendor(): bool
    {
        return $this->role === 'vendor';
    }

    public function sentInvitations()
    {
        return $this->hasMany(VendorInvitation::class,'invited_by');
    }
}

