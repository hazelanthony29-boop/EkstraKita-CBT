<?php

namespace Tests;

use App\Models\Admin;
use App\Models\Pembina;
use App\Models\Siswa;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Auth;

abstract class TestCase extends BaseTestCase
{
    /**
     * Otomatis memilih guard sesuai tipe model (Admin, Pembina, atau Siswa) saat actingAs dipanggil.
     */
    public function actingAs(Authenticatable $user, $guard = null)
    {
        if ($guard === null) {
            $guard = match (true) {
                $user instanceof Admin => 'admin',
                $user instanceof Pembina => 'pembina',
                $user instanceof Siswa => 'siswa',
                default => null,
            };
        }

        if ($guard !== null) {
            Auth::shouldUse($guard);
        }

        return parent::actingAs($user, $guard);
    }
}
