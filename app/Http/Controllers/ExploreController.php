<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ekstrakurikuler;

/**
 * Controller untuk halaman eksplorasi dan detail ekstrakurikuler bagi siswa.
 */
class ExploreController extends Controller
{
    /**
     * Menampilkan daftar ekstrakurikuler dengan filter kategori, pencarian nama, pengurutan, dan ringkasan jadwal.
     */
    public function index(Request $request)
    {
        $query = Ekstrakurikuler::with('jadwals')
            ->withCount(['pendaftarans' => fn ($q) => $q->where('status', 'Diterima')]);

        // Filter opsional berdasarkan kategori (Ekstrakurikuler / Seni & Budaya)
        if ($request->has('kategori') && in_array($request->kategori, ['Ekstrakurikuler', 'Seni & Budaya'])) {
            $query->where('kategori', $request->kategori);
        }

        // Filter opsional berdasarkan kata kunci nama ekskul
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_ekskul', 'like', '%' . $request->search . '%');
        }

        // Pengurutan nama ekskul (default ascending A-Z)
        if ($request->has('sort') && in_array($request->sort, ['asc', 'desc'])) {
            $query->orderBy('nama_ekskul', $request->sort);
        } else {
            $query->orderBy('nama_ekskul', 'asc');
        }

        $ekstrakurikulers = $query->get();

        // Format ringkasan jadwal untuk tampilan kartu (contoh: "Senin & Kamis, 16.00")
        foreach ($ekstrakurikulers as $ekskul) {
            if ($ekskul->jadwals->count() > 0) {
                $days = $ekskul->jadwals->pluck('hari')->unique()->toArray();
                $dayStr = implode(' & ', $days);
                // Ambil jam mulai jadwal pertama sebagai representasi waktu
                $time = \Carbon\Carbon::parse($ekskul->jadwals->first()->jam_mulai)->format('H.i');
                $ekskul->jadwal_summary = $dayStr . ', ' . $time;
            } else {
                $ekskul->jadwal_summary = 'Jadwal belum ditentukan';
            }
        }

        return view('siswa.explore', compact('ekstrakurikulers'));
    }

    /**
     * Menampilkan detail ekstrakurikuler, daftar anggota, status pendaftaran siswa, serta deteksi bentrok kategori/hari.
     */
    public function show($id)
    {
        $ekskul = Ekstrakurikuler::with([
            'jadwals',
            'pembina',
            'ruangan',
            'pendaftarans' => fn ($q) => $q->where('status', 'Diterima')->with('siswa'),
        ])
            ->withCount(['pendaftarans' => fn ($q) => $q->where('status', 'Diterima')])
            ->findOrFail($id);

        if ($ekskul->jadwals->count() > 0) {
            $jadwalText = $ekskul->jadwals->map(function ($j) {
                $mulai = \Carbon\Carbon::parse($j->jam_mulai)->format('H:i');
                $selesai = \Carbon\Carbon::parse($j->jam_selesai)->format('H:i');
                return $j->hari . ', ' . $mulai . ' - ' . $selesai;
            })->implode(' • ');
        } else {
            $jadwalText = 'Jadwal belum ditentukan';
        }

        // Tentukan nama ruangan atau lokasi default jika ruangan belum di-assign
        $lokasiText = $ekskul->ruangan?->nama_ruangan ?? match (true) {
            in_array($ekskul->nama_ekskul, ['Futsal', 'Basket', 'Bola Voli', 'Sepak Bola', 'Paskibra']) => 'Lapangan Olahraga Sekolah',
            in_array($ekskul->nama_ekskul, ['Bulu Tangkis', 'Tenis Meja', 'Karate', 'Taekwondo', 'Pencak Silat']) => 'GOR / Aula Sekolah',
            in_array($ekskul->nama_ekskul, ['Seni Tari', 'Seni Teater', 'Seni Suara', 'Angklung', 'Gamelan', 'Perkusi', 'Seni Musik Modern', 'Band']) => 'Ruang Seni & Budaya',
            default => 'Ruang Kegiatan Sekolah',
        };

        // Cek apakah siswa yang login sudah pernah mendaftar di ekskul ini
        $myRegStatus = null;
        if (auth()->check() && auth()->user()->role === 'Siswa') {
            $myReg = \App\Models\Pendaftaran::where('siswa_id', auth()->id())
                ->where('ekskul_id', $ekskul->id)
                ->first();
            $myRegStatus = $myReg?->status;
        }

        // Jika belum mendaftar di ekskul ini, cek potensi bentrok kategori atau bentrok hari dengan ekskul lain
        $existingCategoryReg = null;
        $dayConflictInfo = null;
        if (auth()->check() && auth()->user()->role === 'Siswa' && !$myRegStatus) {
            $existingPendaftarans = \App\Models\Pendaftaran::with('ekstrakurikuler.jadwals')
                ->where('siswa_id', auth()->id())
                ->whereIn('status', ['Menunggu', 'Diterima'])
                ->get();

            $existingCategoryReg = $existingPendaftarans->first(function ($p) use ($ekskul) {
                return $p->ekstrakurikuler && $p->ekstrakurikuler->kategori === $ekskul->kategori;
            });

            if (!$existingCategoryReg) {
                $chosenDays = $ekskul->jadwals->pluck('hari')->unique()->toArray();
                foreach ($existingPendaftarans as $daftar) {
                    if (!$daftar->ekstrakurikuler) {
                        continue;
                    }
                    $existingDays = $daftar->ekstrakurikuler->jadwals->pluck('hari')->unique()->toArray();
                    $conflictingDays = array_values(array_intersect($chosenDays, $existingDays));
                    if (!empty($conflictingDays)) {
                        $dayConflictInfo = [
                            'ekskul' => $daftar->ekstrakurikuler->nama_ekskul,
                            'hari' => implode(', ', $conflictingDays),
                        ];
                        break;
                    }
                }
            }
        }

        return view('siswa.explore-detail', compact('ekskul', 'jadwalText', 'lokasiText', 'myRegStatus', 'existingCategoryReg', 'dayConflictInfo'));
    }
}
