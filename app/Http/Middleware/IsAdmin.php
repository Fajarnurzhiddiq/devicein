<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sudah login, dan apakah role_id-nya adalah 1 (Admin)
        if (Auth::check() && Auth::user()->role_id == 1) {
            return $next($request); // Lolos, silakan masuk
        }

        // 2. Jika bukan admin, tendang balik ke beranda dengan pesan error
        return redirect('/')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
    }
}
