<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as BaseAuthenticate;

/**
 * Middleware autentikasi kustom yang memeriksa ketiga guard peran (admin, pembina, siswa).
 */
class Authenticate extends BaseAuthenticate
{
    /**
     * Menentukan apakah pengguna terautentikasi pada salah satu guard yang terdaftar.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  array<int, string>  $guards
     */
    protected function authenticate($request, array $guards): void
    {
        if (empty($guards)) {
            $guards = ['admin', 'pembina', 'siswa'];
        }

        foreach ($guards as $guard) {
            if ($this->auth->guard($guard)->check()) {
                $this->auth->shouldUse($guard);
                return;
            }
        }

        $this->unauthenticated($request, $guards);
    }
}
