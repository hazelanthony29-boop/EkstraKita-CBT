<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Models\Ekstrakurikuler;

/**
 * Controller untuk menampilkan jadwal terpadu kegiatan ekstrakurikuler sesuai role pengguna.
 */
class ScheduleController extends Controller
{
    /**
     * Menampilkan jadwal mingguan (Senin–Sabtu) sesuai role pengguna dan mendeteksi bentrok jadwal siswa.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        // Tentukan cakupan ekskul berdasarkan role: Siswa (yang diterima), Pembina (yang dibina), Admin (semua)
        if ($user->role === 'Siswa') {
            $ekskulIds = Pendaftaran::where('siswa_id', $user->id)
                ->where('status', 'Diterima')
                ->pluck('ekskul_id');
        } elseif ($user->role === 'Pembina') {
            $ekskulIds = Ekstrakurikuler::where('pembina_id', $user->id)->pluck('id');
        } else {
            $ekskulIds = Ekstrakurikuler::pluck('id');
        }

        $jadwals = Jadwal::with(['ekstrakurikuler.pembina', 'ekstrakurikuler.ruangan', 'ruangan'])
            ->whereIn('ekskul_id', $ekskulIds)
            ->orderBy('jam_mulai')
            ->get();

        // Tambahkan info lokasi fallback jika ruangan belum di-assign di DB
        foreach ($jadwals as $jadwal) {
            $ekskul = $jadwal->ekstrakurikuler;
            $jadwal->lokasi_display = $jadwal->ruangan?->nama_ruangan
                ?? $ekskul?->ruangan?->nama_ruangan
                ?? match (true) {
                    in_array($ekskul?->nama_ekskul, ['Futsal', 'Basket', 'Bola Voli', 'Sepak Bola', 'Paskibra']) => 'Lapangan Olahraga Sekolah',
                    in_array($ekskul?->nama_ekskul, ['Bulu Tangkis', 'Tenis Meja', 'Karate', 'Taekwondo', 'Pencak Silat']) => 'GOR / Aula Sekolah',
                    in_array($ekskul?->nama_ekskul, ['Seni Tari', 'Seni Teater', 'Seni Suara', 'Angklung', 'Gamelan', 'Perkusi', 'Seni Musik Modern', 'Band']) => 'Ruang Seni & Budaya',
                    default => 'Ruang Kegiatan Sekolah',
                };
        }

        $jadwalsByDay = $jadwals->groupBy('hari');

        // Deteksi potensi bentrok jadwal di hari yang sama (khusus Siswa)
        $conflicts = [];
        if ($user->role === 'Siswa') {
            foreach ($days as $day) {
                $dayItems = ($jadwalsByDay->get($day) ?? collect())->values();
                for ($i = 0; $i < $dayItems->count(); $i++) {
                    for ($j = $i + 1; $j < $dayItems->count(); $j++) {
                        $a = $dayItems[$i];
                        $b = $dayItems[$j];
                        if ($a->jam_mulai < $b->jam_selesai && $b->jam_mulai < $a->jam_selesai) {
                            $namaA = $a->ekstrakurikuler?->nama_ekskul ?? 'Kegiatan';
                            $namaB = $b->ekstrakurikuler?->nama_ekskul ?? 'Kegiatan';
                            $conflicts[] = "{$namaA} dan {$namaB} dijadwalkan pada jam yang hampir bersamaan di hari {$day}.";
                        }
                    }
                }
            }
        }

        // Tentukan tab hari aktif dari query string, atau pilih hari pertama yang memiliki jadwal
        $activeDay = $request->query('hari');
        if (!in_array($activeDay, $days)) {
            $activeDay = collect($days)->first(fn ($d) => ($jadwalsByDay->get($d)?->count() ?? 0) > 0) ?? 'Senin';
        }

        $hasEnrolled = $ekskulIds->count() > 0;

        return view('schedule.index', compact('days', 'jadwalsByDay', 'conflicts', 'activeDay', 'hasEnrolled'));
    }
}
