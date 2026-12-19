<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerAccess
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $user = $request->user();

        if (!$user || !$user->is_active) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('owner.login')
                ->withErrors([
                    'email' => 'Akun Anda tidak aktif.',
                ]);
        }

        if (!$user->isOwner() && !$user->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
