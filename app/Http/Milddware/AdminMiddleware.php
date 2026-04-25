<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Belum login
        if (!auth()->check()) {
            return redirect('/login');
        }

        // Bukan admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}