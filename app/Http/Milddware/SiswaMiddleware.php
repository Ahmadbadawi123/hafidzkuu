<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SiswaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('siswa_id')) {
            return redirect('/login')->with('error', 'Silakan login dulu!');
        }

        return $next($request);
    }
}