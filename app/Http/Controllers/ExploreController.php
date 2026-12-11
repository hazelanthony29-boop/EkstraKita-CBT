<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Support\KegiatanSupport;
use Illuminate\Http\Request;

/**
 * Controller untuk halaman eksplorasi dan detail ekstrakurikuler serta seni budaya bagi siswa.
 */
class ExploreController extends Controller
{
    /**
     * Menampilkan daftar ekstrakurikuler dan seni budaya dengan filter kategori, pencarian nama, pengurutan, dan ringkasan jadwal.
     */
    public function index(Request $request)
    {
        $kategoriFilter = in_array($request->kategori, ['Ekstrakurikuler', 'Seni & Budaya'], true)
            ? $request->kategori
            : null;

        $ekstrakurikulers = KegiatanSupport::combined(['jadwals'], true, $kategoriFilter);

        if ($request->filled('search')) {
            $needle = mb_strtolower($request->search);
            $ekstrakurikulers = $ekstrakurikulers->filter(
                fn ($item) => str_contains(mb_strtolower($item->nama_ekskul), $needle)
            );
        }

        $ekstrakurikulers = $request->sort === 'desc'
            ? $ekstrakurikulers->sortByDesc('nama_ekskul', SORT_NATURAL | SORT_FLAG_CASE)->values()
            : $ekstrakurikulers->sortBy('nama_ekskul', SORT_NATURAL | SORT_FLAG_CASE)->values();

        foreach ($ekstrakurikulers as $ekskul) {
            if ($ekskul->jadwals->count() > 0) {
                $days = $ekskul->jadwals->pluck('hari')->unique()->toArray();
                $time = \Carbon\Carbon::parse($ekskul->jadwals->first()->jam_mulai)->format('H.i');
                $ekskul->jadwal_summary = implode(' & ', $days) . ', ' . $time;
            } else {
                $ekskul->jadwal_summary = 'Jadwal belum ditentukan';
            }
        }

        return view('siswa.explore', compact('ekstrakurikulers'));
    }

    /**
     * Menampilkan detail kegiatan, daftar anggota, status pendaftaran siswa, serta deteksi bentrok tipe/hari.
     */
    public function show(Request $request, $id)
    {
        $type = $request->query('type') === 'senibudaya' ? 'senibudaya' : 'ekstrakurikuler';

        $ekskul = KegiatanSupport::findOrFail($type, (int) $id, [
            'jadwals',
            'pembina',
            'ruangan',
            'pendaftarans' => fn ($q) => $q->where('status', 'Diterima')->with('siswa'),
        ], true);

        if ($ekskul->jadwals->count() > 0) {
            $jadwalText = $ekskul->jadwals->map(function ($j) {
                $mulai = \Carbon\Carbon::parse($j->jam_mulai)->format('H:i');
                $selesai = \Carbon\Carbon::parse($j->jam_selesai)->format('H:i');
                return $j->hari . ', ' . $mulai . ' - ' . $selesai;
            })->implode(' • ');
        } else {
            $jadwalText = 'Jadwal belum ditentukan';
        }

        $lokasiText = KegiatanSupport::resolveLokasi($ekskul);

        $fkColumn = $type === 'senibudaya' ? 'senibudaya_id' : 'ekskul_id';

        $myRegStatus = null;
        if (auth()->check() && auth()->user()->role === 'Siswa') {
            $myReg = Pendaftaran::where('siswa_id', auth()->id())
                ->where($fkColumn, $ekskul->id)
                ->first();
            $myRegStatus = $myReg?->status;
        }

        $existingCategoryReg = null;
        $dayConflictInfo = null;
        if (auth()->check() && auth()->user()->role === 'Siswa' && !$myRegStatus) {
            $existingPendaftarans = Pendaftaran::with(['ekstrakurikuler.jadwals', 'senibudaya.jadwals'])
                ->where('siswa_id', auth()->id())
                ->whereIn('status', ['Menunggu', 'Diterima'])
                ->get();

            $existingCategoryReg = $existingPendaftarans->first(function ($p) use ($type) {
                return $type === 'senibudaya'
                    ? $p->senibudaya_id !== null
                    : $p->ekskul_id !== null;
            });

            if (!$existingCategoryReg) {
                $chosenDays = $ekskul->jadwals->pluck('hari')->unique()->toArray();
                foreach ($existingPendaftarans as $daftar) {
                    $kegiatan = $daftar->kegiatan;
                    if (!$kegiatan) {
                        continue;
                    }
                    $existingDays = $kegiatan->jadwals->pluck('hari')->unique()->toArray();
                    $conflictingDays = array_values(array_intersect($chosenDays, $existingDays));
                    if (!empty($conflictingDays)) {
                        $dayConflictInfo = [
                            'ekskul' => $daftar->kegiatan_nama,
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
