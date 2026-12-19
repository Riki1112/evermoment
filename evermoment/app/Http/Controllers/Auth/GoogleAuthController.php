<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleAuthController extends Controller
{
    // Redirect ke Google login
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Handle callback dari Google
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            Log::info('Google user data:', [
                'id' => $googleUser->id,
                'name' => $googleUser->name,
                'email' => $googleUser->email,
            ]);

            // Cari user berdasarkan google_id
            $findUser = User::where('google_id', $googleUser->id)->first();

            if ($findUser) {
                Log::info('User found by google_id');
                Auth::login($findUser);
                return redirect('/');
            }

            // User belum ada, cek berdasarkan email
            $existingUser = User::where('email', $googleUser->email)->first();

            if ($existingUser) {
                Log::info('User found by email, updating google_id');
                $existingUser->update([
                    'google_id' => $googleUser->id,
                ]);
                Auth::login($existingUser);
                return redirect('/');
            }

            // User baru, buat account baru
            Log::info('Creating new user');

            $newUser = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'role' => 'client',
                'is_active' => true,
                'password' => bcrypt(''),
            ]);

            Log::info('New user created:', ['user_id' => $newUser->id]);

            Auth::login($newUser);
            return redirect('/');

        } catch (Exception $e) {
            Log::error('Google Auth Error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return redirect('/login')->with('error', 'Gagal login dengan Google: ' . $e->getMessage());
        }
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('success', 'Berhasil logout');
    }
}