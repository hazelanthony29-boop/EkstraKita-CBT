<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Pembina;
use App\Models\SeniBudaya;

class ExploreDataSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus akun pembina lama (generik, Ibu Elvia, Pak Ferry) jika masih ada
        Pembina::whereIn('email', [
            'pembina@ekstrakita.com',
            'elvia@ekstrakita.com',
            'ferry@ekstrakita.com',
        ])->delete();

        $ekskuls = [
            'Band' => 'Pengembangan bakat bermain musik dalam format grup band, melatih kekompakan, aransemen lagu, dan performa panggung.',
            'Broadcasting' => 'Pelatihan keterampilan penyiaran, jurnalistik sekolah, fotografi, videografi, serta produksi konten media kreatif.',
            'Karya Ilmiah Remaja (KIR)' => 'Wadah penelitian, eksperimen, dan penulisan karya ilmiah siswa untuk mengasah berpikir kritis dan prestasi akademik.',
            'Palang Merah Remaja (PMR)' => 'Pelatihan kepalangmerahan, kesehatan remaja, kesiapsiagaan bencana, dan keterampilan pertolongan pertama.',
            'Bola Voli' => 'Latihan teknik dasar hingga lanjutan serta pembinaan prestasi olahraga bola voli secara beregu.',
            'Futsal' => 'Latihan teknik individu, strategi permainan, dan pembinaan tim untuk kompetisi futsal antarsekolah.',
            'Karate' => 'Seni bela diri karate untuk melatih kekuatan fisik, teknik bertanding, fokus, serta kedisiplinan diri.',
            'Paskibra' => 'Pasukan pengibar bendera yang melatih baris-berbaris (PBB), kepemimpinan, dan kedisiplinan tinggi.',
            'Pencak Silat' => 'Pelestarian dan pembinaan prestasi seni bela diri tradisional Indonesia melalui latihan jurus dan tanding.',
            'Sepak Bola' => 'Pembinaan olahraga sepak bola lapangan besar meliputi teknik mengolah bola, taktik tim, dan kebugaran fisik.',
            'Taekwondo' => 'Seni bela diri asal Korea untuk melatih ketangkasan, tendangan, kelenturan tubuh, dan prestasi kejuaraan.',
            'Tunas Hijau' => 'Komunitas peduli lingkungan hidup yang aktif dalam kegiatan penghijauan, daur ulang, dan kampanye ramah lingkungan sekolah.',
            'Joyful English' => 'Klub pengembangan kemampuan berbahasa Inggris secara interaktif melalui diskusi, debat, dan permainan edukatif.',
            'Basket' => 'Pembinaan tim dan teknik permainan bola basket mulai dari dribbling, shooting, hingga kerja sama tim.',
            'Bulu Tangkis' => 'Latihan olahraga bulu tangkis untuk menjaga kebugaran tubuh, mengasah refleks, dan persiapan turnamen.',
            'Tenis Meja' => 'Pembinaan keterampilan, kecepatan refleks, dan ketangkasan olahraga tenis meja baik tunggal maupun ganda.',
        ];

        $seni = [
            'Seni Suara' => 'Pelatihan teknik vokal, pernapasan, olah suara solo, maupun paduan suara untuk berbagai acara dan lomba.',
            'Seni Musik Modern' => 'Pengembangan keterampilan bermain alat musik modern seperti gitar, keyboard, bass, dan drum dalam format grup.',
            'Seni Teater' => 'Pembelajaran seni peran, olah tubuh, olah vokal, ekspresi karakter, serta produksi pementasan drama.',
            'Seni Lukis' => 'Eksplorasi seni rupa melalui kegiatan menggambar, sketsa, dan melukis di atas berbagai media kanvas maupun kertas.',
            'Seni Tari' => 'Pembinaan gerak tari tradisional nusantara maupun tari kreasi modern untuk melestarikan budaya dan tampil di panggung.',
            'Angklung' => 'Permainan alat musik tradisional khas Jawa Barat berbahan bambu secara berkelompok untuk melatih harmoni nada.',
            'Gamelan' => 'Pembelajaran dan pertunjukan alat musik ansambel tradisional Sunda atau Degung dengan suasana kolaboratif.',
            'Perkusi' => 'Seni memainkan ritme dan ketukan dinamis menggunakan berbagai instrumen alat musik pukul tradisional maupun modern.',
        ];

        // Hapus data lama yang tidak ada di daftar terbaru agar daftar Explore bersih & sesuai
        Ekstrakurikuler::whereNotIn('nama_ekskul', array_keys($ekskuls))->delete();
        SeniBudaya::whereNotIn('nama_senibudaya', array_keys($seni))->delete();

        $imageMap = [
            'Band' => '/images/kegiatan/band.jpg',
            'Broadcasting' => '/images/kegiatan/broadcasting.jpg',
            'Karya Ilmiah Remaja (KIR)' => '/images/kegiatan/kir.jpg',
            'Palang Merah Remaja (PMR)' => '/images/kegiatan/pmr.jpg',
            'Bola Voli' => '/images/kegiatan/bola-voli.jpg',
            'Futsal' => '/images/kegiatan/futsal.jpg',
            'Karate' => '/images/kegiatan/karate.jpg',
            'Paskibra' => '/images/kegiatan/paskibra.jpg',
            'Pencak Silat' => '/images/kegiatan/pencak-silat.jpg',
            'Sepak Bola' => '/images/kegiatan/sepak-bola.jpg',
            'Taekwondo' => '/images/kegiatan/taekwondo.jpg',
            'Tunas Hijau' => '/images/kegiatan/tunas-hijau.jpg',
            'Joyful English' => '/images/kegiatan/joyful-english.jpg',
            'Basket' => '/images/kegiatan/basket.jpg',
            'Bulu Tangkis' => '/images/kegiatan/bulu-tangkis.jpg',
            'Tenis Meja' => '/images/kegiatan/tenis-meja.jpg',
            'Seni Suara' => '/images/kegiatan/seni-suara.jpg',
            'Seni Musik Modern' => '/images/kegiatan/seni-musik-modern.jpg',
            'Seni Teater' => '/images/kegiatan/seni-teater.jpg',
            'Seni Lukis' => '/images/kegiatan/seni-lukis.jpg',
            'Seni Tari' => '/images/kegiatan/seni-tari.jpg',
            'Angklung' => '/images/kegiatan/angklung.jpg',
            'Gamelan' => '/images/kegiatan/gamelan.jpg',
            'Perkusi' => '/images/kegiatan/perkusi.jpg',
        ];

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        $index = 0;
        $pembinaCounter = 1;
        foreach ($ekskuls as $nama => $deskripsi) {
            $pembinaKegiatan = $this->resolvePembinaForKegiatan($nama, $pembinaCounter++);

            $e = Ekstrakurikuler::updateOrCreate(
                ['nama_ekskul' => $nama],
                [
                    'deskripsi' => $deskripsi,
                    'pembina_id' => $pembinaKegiatan->id,
                    'logo' => $imageMap[$nama] ?? '/images/kegiatan/band.jpg',
                ]
            );

            if ($e->jadwals()->count() == 0) {
                $hari1 = $days[$index % 6];
                $hari2 = $days[($index + 2) % 6];

                Jadwal::create([
                    'ekskul_id' => $e->id,
                    'nama_kegiatan' => 'Latihan Rutin ' . $nama,
                    'hari' => $hari1,
                    'jam_mulai' => '16:15:00',
                    'jam_selesai' => '17:30:00',
                ]);

                Jadwal::create([
                    'ekskul_id' => $e->id,
                    'nama_kegiatan' => 'Latihan Lanjutan ' . $nama,
                    'hari' => $hari2,
                    'jam_mulai' => '16:15:00',
                    'jam_selesai' => '17:30:00',
                ]);
            }
            $index++;
        }

        $seniIndex = 0;
        foreach ($seni as $nama => $deskripsi) {
            $pembinaKegiatan = $this->resolvePembinaForKegiatan($nama, $pembinaCounter++);

            $s = SeniBudaya::updateOrCreate(
                ['nama_senibudaya' => $nama],
                [
                    'deskripsi' => $deskripsi,
                    'pembina_id' => $pembinaKegiatan->id,
                    'logo' => $imageMap[$nama] ?? '/images/kegiatan/seni-teater.jpg',
                ]
            );

            if ($s->jadwals()->count() == 0) {
                $hari1 = $days[($seniIndex + 1) % 6];

                Jadwal::create([
                    'senibudaya_id' => $s->id,
                    'nama_kegiatan' => 'Latihan ' . $nama,
                    'hari' => $hari1,
                    'jam_mulai' => '16:15:00',
                    'jam_selesai' => '17:30:00',
                ]);
            }
            $seniIndex++;
        }
    }

    /**
     * Membuat atau mengambil akun Pembina khusus untuk suatu kegiatan dengan format pembina<kegiatan>@ekstrakita.com.
     */
    private function resolvePembinaForKegiatan(string $namaKegiatan, int $sequence): Pembina
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $namaKegiatan));
        $email = "pembina{$slug}@ekstrakita.com";

        return Pembina::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Pembina ' . $namaKegiatan,
                'password' => Hash::make('password'),
                'nip' => sprintf('19800101%03d', $sequence),
            ]
        );
    }
}
