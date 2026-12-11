<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Pembina;
use App\Models\Pendaftaran;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembinaYesterdayAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembina_sees_yesterday_attendance_recap_for_own_kegiatan(): void
    {
        $pembina = Pembina::factory()->create();
        $ekskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Bulu Tangkis',
            'pembina_id' => $pembina->id,
        ]);

        $jadwal = Jadwal::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan Rutin Bulu Tangkis',
            'hari' => 'Rabu',
            'jam_mulai' => '16:15:00',
            'jam_selesai' => '17:30:00',
        ]);

        $siswaHadir = Siswa::factory()->create(['name' => 'Rafi Pratama']);
        $siswaIzin = Siswa::factory()->create(['name' => 'Nadia Putri']);

        foreach ([$siswaHadir, $siswaIzin] as $siswa) {
            Pendaftaran::create([
                'siswa_id' => $siswa->id,
                'ekskul_id' => $ekskul->id,
                'status' => 'Diterima',
                'tanggal_daftar' => now('Asia/Jakarta')->subDays(7)->toDateString(),
            ]);
        }

        $yesterday = now('Asia/Jakarta')->subDay()->toDateString();

        Absensi::create([
            'jadwal_id' => $jadwal->id,
            'siswa_id' => $siswaHadir->id,
            'tanggal_absen' => $yesterday,
            'status' => 'Hadir',
        ]);

        Absensi::create([
            'jadwal_id' => $jadwal->id,
            'siswa_id' => $siswaIzin->id,
            'tanggal_absen' => $yesterday,
            'status' => 'Izin',
        ]);

        $this->actingAs($pembina)
            ->get(route('attendance.index'))
            ->assertOk()
            ->assertSee('Rekapan Absensi Kemarin')
            ->assertSee('Rafi Pratama')
            ->assertSee('Nadia Putri')
            ->assertDontSee('Belum ada absensi yang tercatat pada hari kemarin');
    }

    public function test_pembina_sees_empty_notice_when_yesterday_has_no_attendance_records(): void
    {
        $pembina = Pembina::factory()->create();
        $ekskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Futsal',
            'pembina_id' => $pembina->id,
        ]);

        Jadwal::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan Rutin Futsal',
            'hari' => 'Kamis',
            'jam_mulai' => '16:15:00',
            'jam_selesai' => '17:30:00',
        ]);

        $siswa = Siswa::factory()->create(['name' => 'Bagas Aditya']);
        Pendaftaran::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $ekskul->id,
            'status' => 'Diterima',
            'tanggal_daftar' => now('Asia/Jakarta')->subDays(7)->toDateString(),
        ]);

        $this->actingAs($pembina)
            ->get(route('attendance.index'))
            ->assertOk()
            ->assertSee('Rekapan Absensi Kemarin')
            ->assertSee('Belum ada absensi yang tercatat pada hari kemarin')
            ->assertSee('Bagas Aditya');
    }

    public function test_pembina_yesterday_recap_does_not_include_other_pembinas_kegiatan(): void
    {
        $pembina = Pembina::factory()->create();
        $otherPembina = Pembina::factory()->create();

        $ownEkskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Bulu Tangkis',
            'pembina_id' => $pembina->id,
        ]);
        $otherEkskul = Ekstrakurikuler::create([
            'nama_ekskul' => 'Basket',
            'pembina_id' => $otherPembina->id,
        ]);

        $ownJadwal = Jadwal::create([
            'ekskul_id' => $ownEkskul->id,
            'nama_kegiatan' => 'Latihan Bulu Tangkis',
            'hari' => 'Rabu',
            'jam_mulai' => '16:15:00',
            'jam_selesai' => '17:30:00',
        ]);
        $otherJadwal = Jadwal::create([
            'ekskul_id' => $otherEkskul->id,
            'nama_kegiatan' => 'Latihan Basket',
            'hari' => 'Rabu',
            'jam_mulai' => '16:15:00',
            'jam_selesai' => '17:30:00',
        ]);

        $ownStudent = Siswa::factory()->create(['name' => 'Siswa Bulu Tangkis']);
        $otherStudent = Siswa::factory()->create(['name' => 'Siswa Basket Rahasia']);

        Pendaftaran::create([
            'siswa_id' => $ownStudent->id,
            'ekskul_id' => $ownEkskul->id,
            'status' => 'Diterima',
            'tanggal_daftar' => now('Asia/Jakarta')->subDays(5)->toDateString(),
        ]);
        Pendaftaran::create([
            'siswa_id' => $otherStudent->id,
            'ekskul_id' => $otherEkskul->id,
            'status' => 'Diterima',
            'tanggal_daftar' => now('Asia/Jakarta')->subDays(5)->toDateString(),
        ]);

        $yesterday = now('Asia/Jakarta')->subDay()->toDateString();
        Absensi::create([
            'jadwal_id' => $ownJadwal->id,
            'siswa_id' => $ownStudent->id,
            'tanggal_absen' => $yesterday,
            'status' => 'Hadir',
        ]);
        Absensi::create([
            'jadwal_id' => $otherJadwal->id,
            'siswa_id' => $otherStudent->id,
            'tanggal_absen' => $yesterday,
            'status' => 'Sakit',
        ]);

        $this->actingAs($pembina)
            ->get(route('attendance.index'))
            ->assertOk()
            ->assertSee('Siswa Bulu Tangkis')
            ->assertDontSee('Siswa Basket Rahasia');
    }
}
