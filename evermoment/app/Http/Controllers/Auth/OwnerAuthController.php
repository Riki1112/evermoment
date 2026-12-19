<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class OwnerAuthController extends Controller
{
    public function create()
    {
        return view('owner.auth.login');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_active' => true,
        ];

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi tidak sesuai, atau akun tidak aktif.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

            $user = Auth::user();

            if (!($user instanceof User) || (!$user->isOwner() && !$user->isAdmin())) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('owner.login')
                ->withErrors([
                    'email' => 'Akun tidak memiliki akses ke portal pemilik.',
                ]);
        }

        return redirect()->intended(
            route('owner.dashboard')
        );
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('owner.login')
            ->with('status', 'Anda berhasil keluar dari sistem.');
    }
}
