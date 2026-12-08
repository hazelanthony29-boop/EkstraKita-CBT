<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk membatasi akses route berdasarkan peran (role) pengguna.
 */
class RoleMiddleware
{
    /**
     * Memeriksa apakah pengguna yang login memiliki salah satu role yang diizinkan.
     * Perbandingan dilakukan secara case-insensitive; jika tidak cocok, kembalikan HTTP 403.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Tolak akses jika belum login atau role pengguna tidak termasuk daftar yang diizinkan
        if (! $request->user() || ! in_array(strtolower($request->user()->role), array_map('strtolower', $roles))) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
