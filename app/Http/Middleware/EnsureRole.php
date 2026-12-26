<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                abort(401, 'Silakan masuk terlebih dahulu.');
            }

            $loginRoute = Route::has('login') ? 'login' : (Route::has('masuk') ? 'masuk' : null);

            return $loginRoute
                ? redirect()->guest(route($loginRoute))
                : abort(401, 'Silakan masuk terlebih dahulu.');
        }

        if (! $user->is_active) {
            if ($request->expectsJson()) {
                abort(403, 'Akun ini sedang dinonaktifkan. Hubungi admin.');
            }

            auth()->guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $loginRoute = Route::has('login') ? 'login' : (Route::has('masuk') ? 'masuk' : null);

            $message = 'Akun ini sedang dinonaktifkan. Hubungi admin.';

            return $loginRoute
                ? redirect()->route($loginRoute)->withErrors(['email' => $message])
                : abort(403, $message);
        }

        if ($roles !== [] && ! in_array($user->role, $roles, true)) {
            abort(403, 'Kamu tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}
