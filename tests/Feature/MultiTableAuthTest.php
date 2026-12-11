<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pembina;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiTableAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_access_admin_dashboard(): void
    {
        $admin = Admin::factory()->create([
            'email' => 'admin.test@ekstrakita.com',
            'password' => Hash::make('password'),
            'nip' => 'ADM999',
        ]);

        $response = $this->post('/login', [
            'login' => 'admin.test@ekstrakita.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard', absolute: false));
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_pembina_can_login_with_nip_and_access_pembina_dashboard(): void
    {
        $pembina = Pembina::factory()->create([
            'email' => 'pembina.test@ekstrakita.com',
            'password' => Hash::make('password'),
            'nip' => 'PBN888',
        ]);

        $response = $this->post('/login', [
            'login' => 'PBN888',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('pembina.dashboard', absolute: false));
        $this->assertAuthenticatedAs($pembina, 'pembina');

        $this->get(route('pembina.dashboard'))->assertOk();
    }

    public function test_siswa_can_login_with_nis_and_access_siswa_dashboard(): void
    {
        $siswa = Siswa::factory()->create([
            'email' => 'siswa.test@ekstrakita.com',
            'password' => Hash::make('password'),
            'nis' => '12699999',
        ]);

        $response = $this->post('/login', [
            'login' => '12699999',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('siswa.dashboard', absolute: false));
        $this->assertAuthenticatedAs($siswa, 'siswa');

        $this->get(route('siswa.dashboard'))->assertOk();
    }

    public function test_authenticated_users_visiting_login_redirect_without_loop(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin)->get('/login')->assertRedirect('/dashboard');
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard', absolute: false));
        \Illuminate\Support\Facades\Auth::guard('admin')->logout();

        $pembina = Pembina::factory()->create();
        $this->actingAs($pembina)->get('/login')->assertRedirect('/dashboard');
        $this->actingAs($pembina)->get('/dashboard')->assertRedirect(route('pembina.dashboard', absolute: false));
        \Illuminate\Support\Facades\Auth::guard('pembina')->logout();

        $siswa = Siswa::factory()->create();
        $this->actingAs($siswa)->get('/login')->assertRedirect('/dashboard');
        $this->actingAs($siswa)->get('/dashboard')->assertRedirect(route('siswa.dashboard', absolute: false));
    }
}
