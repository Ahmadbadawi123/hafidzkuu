<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Ambil user login
        $user = auth()->user();

        // Jika belum login (safety backup)
        if (!$user) {
            return redirect('/login');
        }

        // Ambil role user (lowercase)
        $userRole = strtolower($user->role);

        // Ubah semua parameter role jadi lowercase
        $roles = array_map('strtolower', $roles);

        // Cek apakah role sesuai
        if (!in_array($userRole, $roles)) {
            abort(403, 'Akses ditolak!');
        }

        return $next($request);
    }
}