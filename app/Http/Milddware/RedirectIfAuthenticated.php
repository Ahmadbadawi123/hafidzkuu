<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            return redirect('/dashboard/admin');
        }

        if (session('login_siswa')) {
            return redirect('/dashboard/siswa');
        }

        return $next($request);
    }
}