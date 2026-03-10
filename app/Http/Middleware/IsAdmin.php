<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Jika sudah login dan role adalah admin (kecil semua), izinkan lewat
        if (Auth::check() && strtolower(Auth::user()->role) == 'admin') {
            return $next($request);
        }

        // Jika bukan admin, lempar balik ke halaman utama
        return redirect('/')->with('error', 'Anda tidak memiliki akses admin.');
    }
}