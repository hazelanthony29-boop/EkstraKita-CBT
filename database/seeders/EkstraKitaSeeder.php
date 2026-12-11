<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Jadwal;
use App\Models\Pembina;
use App\Models\Pendaftaran;
use App\Models\SeniBudaya;
use App\Models\Siswa;

class EkstraKitaSeeder extends Seeder
{
    public function run(): void
    {
        $pembina = Pembina::firstOrCreate(
            ['email' => 'pembinaseniteater@ekstrakita.com'],
            [
                'name' => 'Pembina Seni Teater',
                'password' => Hash::make('password'),
                'nip' => '19800101019',
            ]
        );
        
        $teater = SeniBudaya::create([
            'nama_senibudaya' => 'Seni Teater',
            'deskripsi' => 'Ekstrakurikuler Seni Teater.',
            'pembina_id' => $pembina->id,
        ]);

        $jadwal = Jadwal::create([
            'senibudaya_id' => $teater->id,
            'nama_kegiatan' => 'Latihan Rutin Teater',
            'hari' => 'Rabu',
            'jam_mulai' => '16:15:00',
            'jam_selesai' => '17:30:00',
        ]);

        $students = Siswa::where('email', '!=', 'siswa@ekstrakita.com')->get();
        
        foreach ($students as $student) {
            Pendaftaran::create([
                'siswa_id' => $student->id,
                'senibudaya_id' => $teater->id,
                'status' => 'Diterima',
                'tanggal_daftar' => '2026-09-01',
            ]);
        }
    }
}
