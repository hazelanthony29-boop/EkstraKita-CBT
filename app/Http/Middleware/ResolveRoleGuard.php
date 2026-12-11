<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk menentukan guard aktif (admin, pembina, atau siswa) pada setiap request.
 */
class ResolveRoleGuard
{
    /**
     * Memilih guard yang sedang terautentikasi agar auth()->user() dan middleware auth/role bekerja lintas 3 tabel.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        foreach (['admin', 'pembina', 'siswa'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::shouldUse($guard);
                break;
            }
        }

        return $next($request);
    }
}
