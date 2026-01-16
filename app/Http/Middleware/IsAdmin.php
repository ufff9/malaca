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
        // Cek apakah user sudah login dan apakah rolenya ADMIN
        if (Auth::user() && Auth::user()->roles == 'ADMIN') {
            return $next($request);
        }

        // Jika bukan admin, tendang kembali ke halaman utama
        return redirect('/');
    }
}
