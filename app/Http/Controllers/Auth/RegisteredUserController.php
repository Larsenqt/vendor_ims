<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => ['required','confirmed', Rules\Password::defaults()],
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:20',
        ]);

        /*
        |--------------------------------------------------------------------------
        | GENERATE USER NUMBER (ANTI DUPLICATE)
        |--------------------------------------------------------------------------
        */
        $role   = 'vendor';
        $prefix = 'VND';

        $lastVendor = User::where('user_number', 'like', $prefix . '-%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;

        if ($lastVendor) {
            $parts = explode('-', $lastVendor->user_number);
            $lastNumber = isset($parts[1]) ? (int)$parts[1] : 0;
            $nextNumber = $lastNumber + 1;
        }

        $userNumber = $prefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        /*
        |--------------------------------------------------------------------------
        | CREATE USER
        |--------------------------------------------------------------------------
        */
        $user = User::create([
            'user_number'   => $userNumber,
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => $role,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir'  => $request->tempat_lahir,
            'alamat'        => $request->alamat,
            'kota'          => $request->kota,
            'country'       => $request->country,
            'nomor_hp'      => $request->nomor_hp,
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('vendor.dashboard');
    }
}
