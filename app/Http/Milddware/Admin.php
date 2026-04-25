<?php
// app/Http/Middleware/Admin.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user login
        if (!auth()->check()) {
            return redirect('/login');
        }

        // Cek apakah user punya role 'admin'
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Akses ditolak! Hanya admin yang bisa akses.');
        }

        return $next($request);
    }
}