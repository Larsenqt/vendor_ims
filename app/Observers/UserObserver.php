<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Vendor;

class UserObserver
{
    public function created(User $user): void
    {
        if ($user->role === 'vendor') {
            Vendor::create([
                'user_id' => $user->id,
                'status_verifikasi' => 'draft',
            ]);
        }
    }
}
