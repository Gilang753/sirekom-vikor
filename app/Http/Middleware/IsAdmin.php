<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // Tambahkan import ini

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah pengguna sudah login
        // 2. Cek apakah kolom 'role' pada pengguna tersebut adalah 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Lolos, silakan masuk ke halaman admin
        }

        // Jika bukan admin, lempar ke halaman awal atau beri pesan error 403
        abort(403, 'Maaf, halaman ini hanya dapat diakses oleh Admin HemEats.');
    }
}