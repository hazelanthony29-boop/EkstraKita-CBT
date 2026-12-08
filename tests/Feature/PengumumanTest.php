<?php

namespace Tests\Feature;

use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengumumanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_pembina_can_manage_pengumuman(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $pembina = User::factory()->create(['role' => 'Pembina']);
        $ekskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
            'kategori' => 'Ekstrakurikuler',
            'pembina_id' => $pembina->id,
        ]);

        // Admin can view & create
        $this->actingAs($admin)->get(route('pengumuman.index'))->assertOk();

        $this->actingAs($admin)->post(route('pengumuman.store'), [
            'judul' => 'Latihan Gabungan',
            'ekskul_id' => $ekskul->id,
            'level' => 'Penting',
            'isi' => 'Harap membawa sepatu futsal besok.',
        ])->assertRedirect();

        $pengumuman = Pengumuman::first();
        $this->assertNotNull($pengumuman);
        $this->assertEquals('Latihan Gabungan', $pengumuman->judul);
        $this->assertEquals($ekskul->id, $pengumuman->ekskul_id);
        $this->assertEquals('Penting', $pengumuman->level);

        // Pembina can update
        $this->actingAs($pembina)->put(route('pengumuman.update', $pengumuman->id), [
            'judul' => 'Latihan Gabungan (Revisi)',
            'ekskul_id' => '',
            'level' => 'Mendesak',
            'isi' => 'Diubah menjadi untuk semua kegiatan.',
        ])->assertRedirect();

        $pengumuman->refresh();
        $this->assertEquals('Latihan Gabungan (Revisi)', $pengumuman->judul);
        $this->assertNull($pengumuman->ekskul_id);
        $this->assertEquals('Mendesak', $pengumuman->level);

        // Admin can delete
        $this->actingAs($admin)->delete(route('pengumuman.destroy', $pengumuman->id))->assertRedirect();
        $this->assertDatabaseCount('pengumuman', 0);
    }

    public function test_siswa_cannot_access_pengumuman_management(): void
    {
        $siswa = User::factory()->create(['role' => 'Siswa']);

        $this->actingAs($siswa)->get(route('pengumuman.index'))->assertForbidden();
        $this->actingAs($siswa)->post(route('pengumuman.store'), [
            'judul' => 'Tes',
            'level' => 'Biasa',
            'isi' => 'Tes isi',
        ])->assertForbidden();
    }

    public function test_siswa_dashboard_shows_relevant_pengumuman_and_profile_works(): void
    {
        $pembina = User::factory()->create(['role' => 'Pembina']);
        $siswa = User::factory()->create(['role' => 'Siswa']);

        $futsal = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
            'kategori' => 'Ekstrakurikuler',
            'pembina_id' => $pembina->id,
        ]);

        $basket = Ekstrakurikuler::create([
            'nama_ekskul' => 'Basket',
            'kategori' => 'Ekstrakurikuler',
            'pembina_id' => $pembina->id,
        ]);

        Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $futsal->id,
            'status' => 'Diterima',
        ]);

        Pengumuman::create([
            'ekskul_id' => null,
            'user_id' => $pembina->id,
            'judul' => 'Info Umum Sekolah',
            'isi' => 'Libur nasional minggu depan.',
            'level' => 'Biasa',
        ]);

        Pengumuman::create([
            'ekskul_id' => $futsal->id,
            'user_id' => $pembina->id,
            'judul' => 'Info Khusus Futsal',
            'isi' => 'Latihan pindah ke lapangan utama.',
            'level' => 'Mendesak',
        ]);

        Pengumuman::create([
            'ekskul_id' => $basket->id,
            'user_id' => $pembina->id,
            'judul' => 'Info Khusus Basket',
            'isi' => 'Tidak boleh muncul untuk siswa ini.',
            'level' => 'Penting',
        ]);

        $response = $this->actingAs($siswa)->get(route('siswa.dashboard'));
        $response->assertOk();
        $response->assertSee('Info Umum Sekolah');
        $response->assertSee('Info Khusus Futsal');
        $response->assertDontSee('Info Khusus Basket');

        // Profile page remains functional without penilaian table
        $this->actingAs($siswa)->get(route('profile.index'))->assertOk();
    }
}
