<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembinaAttendanceExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('attendance.export'))
            ->assertRedirect(route('login'));
    }

    public function test_siswa_cannot_access_pembina_attendance_export(): void
    {
        $siswa = User::factory()->create(['role' => 'Siswa']);

        $this->actingAs($siswa)
            ->get(route('attendance.export'))
            ->assertForbidden();
    }

    public function test_pembina_cannot_export_other_pembinas_ekskul(): void
    {
        $pembina = User::factory()->create(['role' => 'Pembina']);
        $otherPembina = User::factory()->create(['role' => 'Pembina']);

        $otherEkskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Basket',
            'kategori' => 'Ekstrakurikuler',
            'pembina_id' => $otherPembina->id,
        ]);

        $this->actingAs($pembina)
            ->get(route('attendance.export', [
                'ekskul_id' => $otherEkskul->id,
                'date' => '2026-12-07',
            ]))
            ->assertForbidden();
    }

    public function test_pembina_can_export_selected_ekskul_and_date_as_csv(): void
    {
        $pembina = User::factory()->create([
            'name' => 'Pak Hendra',
            'role' => 'Pembina',
        ]);

        $ekskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
            'kategori' => 'Ekstrakurikuler',
            'pembina_id' => $pembina->id,
        ]);

        $jadwal = Jadwal::create([
            'ekskul_id' => $ekskul->id,
            'hari' => 'Senin',
            'jam_mulai' => '15:00',
            'jam_selesai' => '17:00',
        ]);

        $siswa1 = User::factory()->create([
            'name' => 'Andi Pratama',
            'role' => 'Siswa',
            'nip_nis' => '1001',
            'kelas' => 'XI',
            'rombel' => 'IPA 1',
        ]);
        $siswa2 = User::factory()->create([
            'name' => 'Budi Santoso',
            'role' => 'Siswa',
            'nip_nis' => '1002',
            'kelas' => 'XI',
            'rombel' => 'IPA 2',
        ]);
        $siswaPending = User::factory()->create([
            'name' => 'Citra Dewi',
            'role' => 'Siswa',
            'nip_nis' => '1003',
        ]);

        Pendaftaran::create(['siswa_id' => $siswa1->id, 'ekskul_id' => $ekskul->id, 'status' => 'Diterima']);
        Pendaftaran::create(['siswa_id' => $siswa2->id, 'ekskul_id' => $ekskul->id, 'status' => 'Diterima']);
        Pendaftaran::create(['siswa_id' => $siswaPending->id, 'ekskul_id' => $ekskul->id, 'status' => 'Menunggu']);

        Absensi::create([
            'jadwal_id' => $jadwal->id,
            'siswa_id' => $siswa1->id,
            'status' => 'Hadir',
            'tanggal_absen' => '2026-12-07',
        ]);
        // Attendance on a different date should not affect 2026-12-07
        Absensi::create([
            'jadwal_id' => $jadwal->id,
            'siswa_id' => $siswa2->id,
            'status' => 'Alpa',
            'tanggal_absen' => '2026-12-01',
        ]);

        $response = $this->actingAs($pembina)->get(route('attendance.export', [
            'ekskul_id' => $ekskul->id,
            'date' => '2026-12-07',
        ]));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString(
            'absensi-futsal-2026-12-07.csv',
            $response->headers->get('Content-Disposition')
        );

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('"Nama Kegiatan",Futsal', $csv);
        $this->assertStringContainsString('"Tanggal Pertemuan",2026-12-07', $csv);
        $this->assertStringContainsString('Pembina,"Pak Hendra"', $csv);
        $this->assertStringContainsString('"Total Siswa Terdaftar",2', $csv);
        $this->assertStringContainsString('Hadir,1', $csv);
        $this->assertStringContainsString('"Belum Diisi",1', $csv);

        $this->assertStringContainsString('No,"Nama Siswa",NIS,"Kelas / Rombel",Status', $csv);
        $this->assertStringContainsString('1,"Andi Pratama",1001,"XI IPA 1",Hadir', $csv);
        $this->assertStringContainsString('2,"Budi Santoso",1002,"XI IPA 2","Belum Diisi"', $csv);
        $this->assertStringNotContainsString('Citra Dewi', $csv);
    }

    public function test_admin_can_export_any_ekskul_and_attendance_page_shows_button(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $pembina = User::factory()->create(['role' => 'Pembina']);

        $ekskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Seni Tari',
            'kategori' => 'Seni & Budaya',
            'pembina_id' => $pembina->id,
        ]);

        $page = $this->actingAs($admin)->get(route('attendance.index', [
            'ekskul_id' => $ekskul->id,
            'date' => '2026-12-07',
        ]));
        $page->assertOk();
        $page->assertSee('Export Data');
        $page->assertSee(route('attendance.export', ['ekskul_id' => $ekskul->id, 'date' => '2026-12-07']));

        $this->actingAs($admin)->get(route('attendance.export', [
            'ekskul_id' => $ekskul->id,
            'date' => '2026-12-07',
        ]))->assertOk();
    }
}
