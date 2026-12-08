<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_users_cannot_access_admin_pages_or_export(): void
    {
        $pembina = User::factory()->create(['role' => 'Pembina']);
        $siswa = User::factory()->create(['role' => 'Siswa']);

        $routes = [
            'admin.dashboard',
            'admin.action-center',
            'admin.analitik',
            'admin.kegiatan',
            'admin.pengumuman',
            'admin.export',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($pembina)->get(route($routeName))->assertStatus(403);
            $this->actingAs($siswa)->get(route($routeName))->assertStatus(403);
        }
    }

    public function test_admin_can_view_all_split_monitoring_pages_and_custom_sidebar(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $pembina = User::factory()->create(['role' => 'Pembina', 'name' => 'Pak Budi']);
        $siswa = User::factory()->create(['role' => 'Siswa', 'name' => 'Andi']);
        $ruangan = Ruangan::create([
            'nama_ruangan' => 'Lapangan Basket',
            'kode_ruangan' => 'LAP-01',
            'lokasi' => 'Outdoor',
        ]);

        $basket = Ekstrakurikuler::create([
            'nama_ekskul' => 'Basket',
            'kategori' => 'Ekstrakurikuler',
            'pembina_id' => $pembina->id,
            'ruangan_id' => $ruangan->id,
        ]);

        Ekstrakurikuler::create([
            'nama_ekskul' => 'Teater',
            'kategori' => 'Seni & Budaya',
            'pembina_id' => null,
            'ruangan_id' => null,
        ]);

        $jadwalA = Jadwal::create([
            'ekskul_id' => $basket->id,
            'ruangan_id' => $ruangan->id,
            'hari' => 'Senin',
            'jam_mulai' => '15:00:00',
            'jam_selesai' => '17:00:00',
        ]);

        $futsal = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
            'kategori' => 'Ekstrakurikuler',
            'pembina_id' => $pembina->id,
            'ruangan_id' => $ruangan->id,
        ]);

        Jadwal::create([
            'ekskul_id' => $futsal->id,
            'ruangan_id' => $ruangan->id,
            'hari' => 'Senin',
            'jam_mulai' => '16:00:00',
            'jam_selesai' => '18:00:00',
        ]);

        Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $basket->id,
            'status' => 'Diterima',
        ]);

        Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $futsal->id,
            'status' => 'Menunggu',
        ]);

        Absensi::create([
            'jadwal_id' => $jadwalA->id,
            'siswa_id' => $siswa->id,
            'tanggal_absen' => '2026-12-08',
            'status' => 'Hadir',
        ]);

        Pengumuman::create([
            'ekskul_id' => null,
            'user_id' => $admin->id,
            'judul' => 'Rapat Koordinasi Pembina',
            'isi' => 'Dilaksanakan hari Jumat.',
            'level' => 'Penting',
        ]);

        // 1. Home (KPI) + Sidebar check (no Pembina operational menus)
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Admin Dashboard')
            ->assertSee('100%')
            ->assertSee('Action Center')
            ->assertSee('Analitik & Grafik', false)
            ->assertSee('Data Kegiatan')
            ->assertSee('Info Pengumuman')
            ->assertDontSee('Pengajuan Anggota')
            ->assertDontSee('Data Ruangan');

        // 2. Action Center
        $this->actingAs($admin)->get(route('admin.action-center'))
            ->assertStatus(200)
            ->assertSee('Action Center Sekolah')
            ->assertSee('Lapangan Basket')
            ->assertSee('Teater');

        // 3. Analitik & Grafik
        $this->actingAs($admin)->get(route('admin.analitik'))
            ->assertStatus(200)
            ->assertSee('Analitik & Grafik', false)
            ->assertSee('Distribusi Anggota per Ekstrakurikuler');

        // 4. Data Kegiatan
        $this->actingAs($admin)->get(route('admin.kegiatan'))
            ->assertStatus(200)
            ->assertSee('Data Kegiatan Sekolah')
            ->assertSee('Basket')
            ->assertSee('Pak Budi');

        // 5. Info Pengumuman
        $this->actingAs($admin)->get(route('admin.pengumuman'))
            ->assertStatus(200)
            ->assertSee('Info Pengumuman')
            ->assertSee('Rapat Koordinasi Pembina')
            ->assertSee('Dilaksanakan hari Jumat.');
    }

    public function test_pembina_sidebar_still_shows_operational_menus(): void
    {
        $pembina = User::factory()->create(['role' => 'Pembina']);

        $this->actingAs($pembina)->get(route('pembina.dashboard'))
            ->assertStatus(200)
            ->assertSee('Pengajuan Anggota')
            ->assertSee('Attendance')
            ->assertSee('Kelola Kegiatan')
            ->assertSee('Data Ruangan');
    }

    public function test_admin_can_export_school_summary_csv(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $pembina = User::factory()->create(['role' => 'Pembina', 'name' => 'Bu Sari']);
        Ekstrakurikuler::create([
            'nama_ekskul' => 'Paduan Suara',
            'kategori' => 'Seni & Budaya',
            'pembina_id' => $pembina->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.export'));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));

        $content = $response->streamedContent();
        $this->assertStringContainsString('Laporan Rekapitulasi Ekstrakurikuler Sekolah - EkstraKita', $content);
        $this->assertStringContainsString('Paduan Suara', $content);
        $this->assertStringContainsString('Bu Sari', $content);
    }
}
