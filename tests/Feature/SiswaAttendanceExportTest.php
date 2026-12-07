<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaAttendanceExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('siswa.attendance.export'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_siswa_cannot_access_siswa_attendance_export(): void
    {
        $pembina = User::factory()->create(['role' => 'Pembina']);
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($pembina)
            ->get(route('siswa.attendance.export'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('siswa.attendance.export'))
            ->assertForbidden();
    }

    public function test_siswa_can_export_all_attendance_records_with_info_and_summary(): void
    {
        $siswa = User::factory()->create([
            'name' => 'Budi Santoso',
            'role' => 'Siswa',
            'nip_nis' => '1234567890',
            'kelas' => 'XI',
            'rombel' => 'IPA 2',
        ]);

        $otherSiswa = User::factory()->create(['role' => 'Siswa']);

        $futsal = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
            'kategori' => 'Ekstrakurikuler',
        ]);
        $tari = Ekstrakurikuler::create([
            'nama_ekskul' => 'Seni Tari',
            'kategori' => 'Seni & Budaya',
        ]);

        $jadwalFutsal = Jadwal::create([
            'ekskul_id' => $futsal->id,
            'hari' => 'Senin',
            'jam_mulai' => '15:00',
            'jam_selesai' => '17:00',
        ]);
        $jadwalTari = Jadwal::create([
            'ekskul_id' => $tari->id,
            'hari' => 'Rabu',
            'jam_mulai' => '15:00',
            'jam_selesai' => '17:00',
        ]);

        Absensi::create([
            'jadwal_id' => $jadwalFutsal->id,
            'siswa_id' => $siswa->id,
            'status' => 'Hadir',
            'tanggal_absen' => '2026-10-05',
        ]);
        Absensi::create([
            'jadwal_id' => $jadwalTari->id,
            'siswa_id' => $siswa->id,
            'status' => 'Sakit',
            'tanggal_absen' => '2026-11-12',
        ]);
        Absensi::create([
            'jadwal_id' => $jadwalFutsal->id,
            'siswa_id' => $siswa->id,
            'status' => 'Alpa',
            'tanggal_absen' => '2026-11-19',
        ]);

        // Another student's record should not appear in Budi's export
        Absensi::create([
            'jadwal_id' => $jadwalFutsal->id,
            'siswa_id' => $otherSiswa->id,
            'status' => 'Hadir',
            'tanggal_absen' => '2026-11-20',
        ]);

        $response = $this->actingAs($siswa)->get(route('siswa.attendance.export'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $contentDisposition = $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('kehadiran-siswa-budi-santoso-', $contentDisposition);
        $this->assertStringContainsString('.csv', $contentDisposition);

        $csv = $response->streamedContent();

        // Starts with UTF-8 BOM
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);

        // Student info & summary
        $this->assertStringContainsString('Budi Santoso', $csv);
        $this->assertStringContainsString('1234567890', $csv);
        $this->assertStringContainsString('XI IPA 2', $csv);
        $this->assertStringContainsString('Hadir,"1 Sesi"', $csv);
        $this->assertStringContainsString('"Tidak Hadir","1 Sesi"', $csv);
        $this->assertStringContainsString('Izin,"1 Sesi"', $csv);
        $this->assertStringContainsString('"Total Sesi","3 Sesi"', $csv);
        $this->assertStringContainsString('"Persentase Kehadiran",33%', $csv);

        // All attendance rows across different months and activities
        $this->assertStringContainsString('Tanggal,"Nama Kegiatan",Kategori,Status', $csv);
        $this->assertStringContainsString('"05 Okt 2026",Futsal,Ekstrakurikuler,Hadir', $csv);
        $this->assertStringContainsString('"12 Nov 2026","Seni Tari","Seni & Budaya",Izin', $csv);
        $this->assertStringContainsString('"19 Nov 2026",Futsal,Ekstrakurikuler,"Tidak Hadir"', $csv);
        $this->assertStringNotContainsString('20 Nov 2026', $csv);
    }

    public function test_siswa_with_no_attendance_can_still_export_csv(): void
    {
        $siswa = User::factory()->create([
            'name' => 'Siti Aminah',
            'role' => 'Siswa',
        ]);

        $response = $this->actingAs($siswa)->get(route('siswa.attendance.export'));

        $response->assertOk();
        $csv = $response->streamedContent();

        $this->assertStringContainsString('Siti Aminah', $csv);
        $this->assertStringContainsString('"Total Sesi","0 Sesi"', $csv);
        $this->assertStringContainsString('"Persentase Kehadiran",0%', $csv);
        $this->assertStringContainsString('"Belum ada data kehadiran"', $csv);
        $this->assertStringContainsString('Tanggal,"Nama Kegiatan",Kategori,Status', $csv);
    }

    public function test_siswa_attendance_page_displays_export_data_button(): void
    {
        $siswa = User::factory()->create(['role' => 'Siswa']);

        $response = $this->actingAs($siswa)->get(route('siswa.attendance'));

        $response->assertOk();
        $response->assertSee(route('siswa.attendance.export'));
        $response->assertSee('Export Data');
    }
}
