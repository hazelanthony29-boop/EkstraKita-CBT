<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Ekstrakurikuler;
use App\Models\Pembina;
use App\Models\Pendaftaran;
use App\Models\SeniBudaya;
use App\Models\Siswa;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembinaPengajuanTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembina_only_sees_registrations_for_own_kegiatan(): void
    {
        $pembinaBuluTangkis = Pembina::factory()->create(['email' => 'pembinabulutangkis@ekstrakita.com']);
        $pembinaFutsal = Pembina::factory()->create(['email' => 'pembinafutsal@ekstrakita.com']);

        $buluTangkis = Ekstrakurikuler::create([
            'nama_ekskul' => 'Bulu Tangkis',
            'pembina_id' => $pembinaBuluTangkis->id,
        ]);

        $futsal = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
            'pembina_id' => $pembinaFutsal->id,
        ]);

        $siswa1 = Siswa::factory()->create(['name' => 'Siswa Bulu Tangkis']);
        $siswa2 = Siswa::factory()->create(['name' => 'Siswa Futsal']);

        Pendaftaran::create([
            'siswa_id' => $siswa1->id,
            'ekskul_id' => $buluTangkis->id,
            'status' => 'Menunggu',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        Pendaftaran::create([
            'siswa_id' => $siswa2->id,
            'ekskul_id' => $futsal->id,
            'status' => 'Menunggu',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $this->actingAs($pembinaBuluTangkis)
            ->get(route('pembina.dashboard'))
            ->assertOk()
            ->assertSee('Siswa Bulu Tangkis')
            ->assertDontSee('Siswa Futsal');
    }

    public function test_pembina_cannot_filter_by_other_kegiatan(): void
    {
        $pembinaBuluTangkis = Pembina::factory()->create();
        $pembinaFutsal = Pembina::factory()->create();

        Ekstrakurikuler::create([
            'nama_ekskul' => 'Bulu Tangkis',
            'pembina_id' => $pembinaBuluTangkis->id,
        ]);

        $futsal = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
            'pembina_id' => $pembinaFutsal->id,
        ]);

        $this->actingAs($pembinaBuluTangkis)
            ->get(route('pengajuan.index', ['ekskul_id' => 'ekskul:' . $futsal->id]))
            ->assertForbidden();
    }

    public function test_pembina_can_approve_and_reject_own_kegiatan_but_forbidden_for_others(): void
    {
        $pembinaBuluTangkis = Pembina::factory()->create();
        $pembinaTari = Pembina::factory()->create();

        $buluTangkis = Ekstrakurikuler::create([
            'nama_ekskul' => 'Bulu Tangkis',
            'pembina_id' => $pembinaBuluTangkis->id,
        ]);

        $seniTari = SeniBudaya::create([
            'nama_senibudaya' => 'Seni Tari',
            'pembina_id' => $pembinaTari->id,
        ]);

        $siswa1 = Siswa::factory()->create();
        $siswa2 = Siswa::factory()->create();
        $siswa3 = Siswa::factory()->create();

        $pendaftaranOwn1 = Pendaftaran::create([
            'siswa_id' => $siswa1->id,
            'ekskul_id' => $buluTangkis->id,
            'status' => 'Menunggu',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $pendaftaranOwn2 = Pendaftaran::create([
            'siswa_id' => $siswa2->id,
            'ekskul_id' => $buluTangkis->id,
            'status' => 'Menunggu',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $pendaftaranOther = Pendaftaran::create([
            'siswa_id' => $siswa3->id,
            'senibudaya_id' => $seniTari->id,
            'status' => 'Menunggu',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $this->actingAs($pembinaBuluTangkis)
            ->post(route('pembina.pendaftaran.approve', $pendaftaranOwn1->id))
            ->assertRedirect();
        $this->assertSame('Diterima', $pendaftaranOwn1->fresh()->status);

        $this->actingAs($pembinaBuluTangkis)
            ->post(route('pembina.pendaftaran.reject', $pendaftaranOwn2->id))
            ->assertRedirect();
        $this->assertSame('Ditolak', $pendaftaranOwn2->fresh()->status);

        $this->actingAs($pembinaBuluTangkis)
            ->post(route('pembina.pendaftaran.approve', $pendaftaranOther->id))
            ->assertForbidden();
        $this->assertSame('Menunggu', $pendaftaranOther->fresh()->status);

        $this->actingAs($pembinaBuluTangkis)
            ->post(route('pembina.pendaftaran.reject', $pendaftaranOther->id))
            ->assertForbidden();
        $this->assertSame('Menunggu', $pendaftaranOther->fresh()->status);
    }

    public function test_admin_can_view_and_process_all_kegiatan_registrations(): void
    {
        $admin = Admin::factory()->create();
        $pembina = Pembina::factory()->create();

        $futsal = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
            'pembina_id' => $pembina->id,
        ]);

        $siswa = Siswa::factory()->create(['name' => 'Siswa Test Admin']);
        $pendaftaran = Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $futsal->id,
            'status' => 'Menunggu',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->get(route('pengajuan.index'))
            ->assertOk()
            ->assertSee('Siswa Test Admin');

        $this->actingAs($admin)
            ->post(route('pengajuan.approve', $pendaftaran->id))
            ->assertRedirect();
        $this->assertSame('Diterima', $pendaftaran->fresh()->status);
    }

    public function test_database_seeder_creates_dedicated_pembina_per_kegiatan_without_legacy_accounts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseMissing('pembina', ['email' => 'pembina@ekstrakita.com']);
        $this->assertDatabaseMissing('pembina', ['email' => 'elvia@ekstrakita.com']);
        $this->assertDatabaseMissing('pembina', ['email' => 'ferry@ekstrakita.com']);

        $this->assertSame(24, Pembina::count());
        $this->assertDatabaseHas('pembina', ['email' => 'pembinabulutangkis@ekstrakita.com']);
        $this->assertDatabaseHas('pembina', ['email' => 'pembinafutsal@ekstrakita.com']);
        $this->assertDatabaseHas('pembina', ['email' => 'pembinasenitari@ekstrakita.com']);

        $buluTangkis = Ekstrakurikuler::where('nama_ekskul', 'Bulu Tangkis')->firstOrFail();
        $this->assertSame('pembinabulutangkis@ekstrakita.com', $buluTangkis->pembina->email);
    }
}
