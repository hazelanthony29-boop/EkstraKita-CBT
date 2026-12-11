<?php

namespace Tests\Feature;

use App\Models\Ekstrakurikuler;
use App\Models\Pembina;
use App\Models\Pendaftaran;
use App\Models\SeniBudaya;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TransactionAndTriggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_pendaftaran_store_saves_both_tables_and_triggers_insert_log(): void
    {
        $siswa = Siswa::factory()->create([
            'name' => 'Siswa Awal',
            'nis' => '10001',
            'kelas' => 'X',
            'rombel' => 'PPLG X-1',
        ]);

        $ekskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
        ]);

        $response = $this->actingAs($siswa)->post(route('siswa.pendaftaran.store'), [
            'name' => 'Siswa Diperbarui',
            'nip_nis' => '20002',
            'kelas' => 'XI',
            'jurusan' => 'PPLG',
            'nomor_rombel' => '2',
            'ekskul_id' => $ekskul->id,
            'persetujuan' => 'on',
        ]);

        $response->assertRedirect(route('siswa.dashboard'));

        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'name' => 'Siswa Diperbarui',
            'nis' => '20002',
            'kelas' => 'XI',
            'rombel' => 'PPLG XI-2',
        ]);

        $pendaftaran = Pendaftaran::where('siswa_id', $siswa->id)
            ->where('ekskul_id', $ekskul->id)
            ->first();

        $this->assertNotNull($pendaftaran);
        $this->assertSame('Menunggu', $pendaftaran->status);

        $this->assertDatabaseHas('log_pendaftaran', [
            'pendaftaran_id' => $pendaftaran->id,
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'aksi' => 'INSERT',
            'status_lama' => null,
            'status_baru' => 'Menunggu',
        ]);
    }

    public function test_pendaftaran_store_rolls_back_user_update_when_pendaftaran_insert_fails(): void
    {
        $siswa = Siswa::factory()->create([
            'name' => 'Nama Asli',
            'nis' => '11111',
            'kelas' => 'X',
            'rombel' => 'TJKT X-1',
        ]);

        $ekskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Basket',
        ]);

        Pendaftaran::creating(function () {
            throw new \RuntimeException('Simulated failure on pendaftaran insert');
        });

        try {
            $response = $this->actingAs($siswa)->post(route('siswa.pendaftaran.store'), [
                'name' => 'Nama Gagal',
                'nip_nis' => '99999',
                'kelas' => 'XII',
                'jurusan' => 'PPLG',
                'nomor_rombel' => '3',
                'ekskul_id' => $ekskul->id,
                'persetujuan' => 'on',
            ]);

            $response->assertStatus(500);
        } finally {
            Pendaftaran::flushEventListeners();
        }

        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'name' => 'Nama Asli',
            'nis' => '11111',
            'kelas' => 'X',
            'rombel' => 'TJKT X-1',
        ]);

        $this->assertDatabaseCount('pendaftaran', 0);
        $this->assertDatabaseCount('log_pendaftaran', 0);
    }

    public function test_triggers_record_update_and_delete_events_on_pendaftaran(): void
    {
        $pembina = Pembina::factory()->create();
        $siswa = Siswa::factory()->create();
        $seni = SeniBudaya::create([
            'nama_senibudaya' => 'Seni Tari',
            'pembina_id' => $pembina->id,
        ]);

        $pendaftaran = Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'senibudaya_id' => $seni->id,
            'tanggal_daftar' => now()->toDateString(),
            'status' => 'Menunggu',
        ]);

        $this->actingAs($pembina)
            ->post(route('pembina.pendaftaran.approve', $pendaftaran->id))
            ->assertRedirect();

        $this->assertDatabaseHas('log_pendaftaran', [
            'pendaftaran_id' => $pendaftaran->id,
            'aksi' => 'UPDATE',
            'status_lama' => 'Menunggu',
            'status_baru' => 'Diterima',
        ]);

        $pendaftaran->delete();

        $this->assertDatabaseHas('log_pendaftaran', [
            'pendaftaran_id' => $pendaftaran->id,
            'aksi' => 'DELETE',
            'status_lama' => 'Diterima',
            'status_baru' => null,
        ]);

        $this->assertSame(
            3,
            DB::table('log_pendaftaran')->where('pendaftaran_id', $pendaftaran->id)->count()
        );
    }
}
