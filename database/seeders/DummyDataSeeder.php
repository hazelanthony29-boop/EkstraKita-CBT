<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Ruangan;
use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Models\Absensi;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Master Ruangan
        $ruanganData = [
            ['nama_ruangan' => 'Lapangan Olahraga Sekolah', 'kode_ruangan' => 'LAP-01', 'lokasi' => 'Area Lapangan Utama'],
            ['nama_ruangan' => 'GOR / Aula Sekolah', 'kode_ruangan' => 'GOR-01', 'lokasi' => 'Gedung Olahraga Lantai 1'],
            ['nama_ruangan' => 'Ruang Seni & Budaya', 'kode_ruangan' => 'SNB-01', 'lokasi' => 'Gedung Seni Lantai 2'],
            ['nama_ruangan' => 'Ruang Teater 402', 'kode_ruangan' => 'TTR-402', 'lokasi' => 'Gedung Utama Lantai 4'],
            ['nama_ruangan' => 'Lab Komputer & Broadcasting', 'kode_ruangan' => 'LAB-02', 'lokasi' => 'Gedung Kejuruan Lantai 2'],
            ['nama_ruangan' => 'Ruang Kegiatan Sekolah', 'kode_ruangan' => 'RKS-01', 'lokasi' => 'Gedung Serbaguna'],
        ];

        $ruangans = [];
        foreach ($ruanganData as $r) {
            $ruangans[$r['nama_ruangan']] = Ruangan::firstOrCreate(
                ['nama_ruangan' => $r['nama_ruangan']],
                ['kode_ruangan' => $r['kode_ruangan'], 'lokasi' => $r['lokasi']]
            );
        }

        // Kaitkan ruangan_id pada Ekstrakurikuler & Jadwal yang belum memiliki ruangan_id
        $allEkskuls = Ekstrakurikuler::with('jadwals')->get();
        foreach ($allEkskuls as $ekskul) {
            $targetRuangan = match (true) {
                in_array($ekskul->nama_ekskul, ['Futsal', 'Basket', 'Bola Voli', 'Sepak Bola', 'Paskibra']) => $ruangans['Lapangan Olahraga Sekolah'],
                in_array($ekskul->nama_ekskul, ['Bulu Tangkis', 'Tenis Meja', 'Karate', 'Taekwondo', 'Pencak Silat']) => $ruangans['GOR / Aula Sekolah'],
                $ekskul->nama_ekskul === 'Seni Teater' => $ruangans['Ruang Teater 402'],
                $ekskul->nama_ekskul === 'Broadcasting' => $ruangans['Lab Komputer & Broadcasting'],
                in_array($ekskul->nama_ekskul, ['Seni Tari', 'Seni Suara', 'Angklung', 'Gamelan', 'Perkusi', 'Seni Musik Modern', 'Band', 'Seni Lukis']) => $ruangans['Ruang Seni & Budaya'],
                default => $ruangans['Ruang Kegiatan Sekolah'],
            };

            if (!$ekskul->ruangan_id) {
                $ekskul->update(['ruangan_id' => $targetRuangan->id]);
            }

            foreach ($ekskul->jadwals as $jadwal) {
                if (!$jadwal->ruangan_id) {
                    $jadwal->update(['ruangan_id' => $targetRuangan->id]);
                }
            }
        }

        // 2. Akun Pembina Tambahan (tetap pertahankan pembina@ekstrakita.com sebagai pembina utama)
        $extraPembinas = [
            ['name' => 'Ibu Elvia Rahmawati', 'email' => 'elvia@ekstrakita.com', 'nip_nis' => '19880412001'],
            ['name' => 'Pak Ferry Kurniawan', 'email' => 'ferry@ekstrakita.com', 'nip_nis' => '19900715002'],
        ];

        foreach ($extraPembinas as $p) {
            User::firstOrCreate(
                ['email' => $p['email']],
                [
                    'name' => $p['name'],
                    'password' => Hash::make('password'),
                    'role' => 'Pembina',
                    'nip_nis' => $p['nip_nis'],
                ]
            );
        }

        // 3. Akun Siswa Dummy Tambahan
        $dummyStudentsData = [
            ['name' => 'Dimas Fajar Nugroho', 'email' => 'dimas@ekstrakita.com', 'nip_nis' => '12589790', 'kelas' => 'XI', 'rombel' => 'PPLG XI-1'],
            ['name' => 'Farah Nabila Zahra', 'email' => 'farah@ekstrakita.com', 'nip_nis' => '12519191', 'kelas' => 'XI', 'rombel' => 'MPLB XI-2'],
            ['name' => 'Rizky Maulana', 'email' => 'rizky@ekstrakita.com', 'nip_nis' => '12610938', 'kelas' => 'X', 'rombel' => 'HTL X-2'],
            ['name' => 'Nadia Kusuma Putri', 'email' => 'nadia@ekstrakita.com', 'nip_nis' => '12510445', 'kelas' => 'XI', 'rombel' => 'DKV XI-1'],
            ['name' => 'Rafi Pratama Putra', 'email' => 'rafi@ekstrakita.com', 'nip_nis' => '12610812', 'kelas' => 'X', 'rombel' => 'TJKT X-2'],
            ['name' => 'Salsaabila Azzahra', 'email' => 'salsa@ekstrakita.com', 'nip_nis' => '12410331', 'kelas' => 'XII', 'rombel' => 'KLN XII-1'],
            ['name' => 'Kevin Wijaya', 'email' => 'kevin@ekstrakita.com', 'nip_nis' => '12610774', 'kelas' => 'X', 'rombel' => 'PMN X-2'],
            ['name' => 'Tania Maharani', 'email' => 'tania@ekstrakita.com', 'nip_nis' => '12410559', 'kelas' => 'XII', 'rombel' => 'PPLG XII-3'],
        ];

        $students = [];
        foreach ($dummyStudentsData as $s) {
            $students[$s['email']] = User::firstOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'password' => Hash::make('password'),
                    'role' => 'Siswa',
                    'nip_nis' => $s['nip_nis'],
                    'kelas' => $s['kelas'],
                    'rombel' => $s['rombel'],
                ]
            );
        }

        // Ambil juga siswa bawaan UserSeeder (alya, bagas, citra) jika ada
        foreach (['alya@ekstrakita.com', 'bagas@ekstrakita.com', 'citra@ekstrakita.com'] as $email) {
            $u = User::where('email', $email)->first();
            if ($u) {
                $students[$email] = $u;
            }
        }

        // 4. Pendaftaran Dummy (Diterima, Menunggu, Ditolak)
        $ekskulByName = Ekstrakurikuler::with('jadwals')->get()->keyBy('nama_ekskul');

        $registrations = [
            // Diterima
            ['email' => 'dimas@ekstrakita.com', 'ekskul' => 'Futsal', 'status' => 'Diterima', 'days_ago' => 14],
            ['email' => 'dimas@ekstrakita.com', 'ekskul' => 'Seni Tari', 'status' => 'Diterima', 'days_ago' => 14],
            ['email' => 'farah@ekstrakita.com', 'ekskul' => 'Basket', 'status' => 'Diterima', 'days_ago' => 12],
            ['email' => 'farah@ekstrakita.com', 'ekskul' => 'Seni Suara', 'status' => 'Diterima', 'days_ago' => 12],
            ['email' => 'rizky@ekstrakita.com', 'ekskul' => 'Paskibra', 'status' => 'Diterima', 'days_ago' => 10],
            ['email' => 'rizky@ekstrakita.com', 'ekskul' => 'Angklung', 'status' => 'Diterima', 'days_ago' => 10],
            ['email' => 'nadia@ekstrakita.com', 'ekskul' => 'Broadcasting', 'status' => 'Diterima', 'days_ago' => 9],
            ['email' => 'nadia@ekstrakita.com', 'ekskul' => 'Seni Lukis', 'status' => 'Diterima', 'days_ago' => 9],
            ['email' => 'rafi@ekstrakita.com', 'ekskul' => 'Bulu Tangkis', 'status' => 'Diterima', 'days_ago' => 8],
            ['email' => 'rafi@ekstrakita.com', 'ekskul' => 'Perkusi', 'status' => 'Diterima', 'days_ago' => 8],
            ['email' => 'alya@ekstrakita.com', 'ekskul' => 'Basket', 'status' => 'Diterima', 'days_ago' => 11],
            ['email' => 'bagas@ekstrakita.com', 'ekskul' => 'Futsal', 'status' => 'Diterima', 'days_ago' => 11],
            ['email' => 'citra@ekstrakita.com', 'ekskul' => 'Bola Voli', 'status' => 'Diterima', 'days_ago' => 11],

            // Menunggu Persetujuan (untuk demo Approve/Reject di Dashboard Pembina)
            ['email' => 'salsa@ekstrakita.com', 'ekskul' => 'Karya Ilmiah Remaja (KIR)', 'status' => 'Menunggu', 'days_ago' => 2],
            ['email' => 'salsa@ekstrakita.com', 'ekskul' => 'Gamelan', 'status' => 'Menunggu', 'days_ago' => 2],
            ['email' => 'kevin@ekstrakita.com', 'ekskul' => 'Taekwondo', 'status' => 'Menunggu', 'days_ago' => 1],
            ['email' => 'tania@ekstrakita.com', 'ekskul' => 'Seni Musik Modern', 'status' => 'Menunggu', 'days_ago' => 1],

            // Ditolak (untuk demo riwayat Ditolak di Dashboard Pembina)
            ['email' => 'tania@ekstrakita.com', 'ekskul' => 'Karate', 'status' => 'Ditolak', 'days_ago' => 5],
            ['email' => 'kevin@ekstrakita.com', 'ekskul' => 'Seni Teater', 'status' => 'Ditolak', 'days_ago' => 4],
        ];

        $acceptedPairs = [];
        foreach ($registrations as $reg) {
            $student = $students[$reg['email']] ?? null;
            $ekskul = $ekskulByName[$reg['ekskul']] ?? null;

            if (!$student || !$ekskul) {
                continue;
            }

            $pendaftaran = Pendaftaran::firstOrCreate(
                ['siswa_id' => $student->id, 'ekskul_id' => $ekskul->id],
                [
                    'status' => $reg['status'],
                    'tanggal_daftar' => now('Asia/Jakarta')->subDays($reg['days_ago'])->toDateString(),
                ]
            );

            if ($pendaftaran->status === 'Diterima') {
                $acceptedPairs[] = ['student' => $student, 'ekskul' => $ekskul];
            }
        }

        // 5. Data Riwayat Absensi Dummy (hari ini & 7 hari lalu)
        $absensiStatuses = ['Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Alpa'];
        $dates = [
            now('Asia/Jakarta')->toDateString(),
            now('Asia/Jakarta')->subDays(7)->toDateString(),
        ];

        foreach ($acceptedPairs as $idx => $pair) {
            $firstJadwal = $pair['ekskul']->jadwals->first();
            if (!$firstJadwal) {
                continue;
            }

            foreach ($dates as $dIdx => $dateStr) {
                $statusPick = $absensiStatuses[($idx + $dIdx) % count($absensiStatuses)];
                Absensi::firstOrCreate(
                    [
                        'jadwal_id' => $firstJadwal->id,
                        'siswa_id' => $pair['student']->id,
                        'tanggal_absen' => $dateStr,
                    ],
                    ['status' => $statusPick]
                );
            }
        }
    }
}
