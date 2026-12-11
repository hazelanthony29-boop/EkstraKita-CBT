<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Models\SeniBudaya;
use App\Support\KegiatanSupport;
use Illuminate\Http\Request;

/**
 * Controller untuk menampilkan jadwal terpadu kegiatan ekstrakurikuler dan seni budaya sesuai role pengguna.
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

        if ($user->role === 'Siswa') {
            $accepted = Pendaftaran::where('siswa_id', $user->id)
                ->where('status', 'Diterima')
                ->get(['ekskul_id', 'senibudaya_id']);
            $ekskulIds = $accepted->pluck('ekskul_id')->filter()->values();
            $seniIds = $accepted->pluck('senibudaya_id')->filter()->values();
        } elseif ($user->role === 'Pembina') {
            $ekskulIds = Ekstrakurikuler::where('pembina_id', $user->id)->pluck('id');
            $seniIds = SeniBudaya::where('pembina_id', $user->id)->pluck('id');
        } else {
            $ekskulIds = Ekstrakurikuler::pluck('id');
            $seniIds = SeniBudaya::pluck('id');
        }

        $jadwals = collect();
        if ($ekskulIds->isNotEmpty() || $seniIds->isNotEmpty()) {
            $jadwals = Jadwal::with([
                'ekstrakurikuler.pembina',
                'ekstrakurikuler.ruangan',
                'senibudaya.pembina',
                'senibudaya.ruangan',
                'ruangan',
            ])
                ->where(function ($q) use ($ekskulIds, $seniIds) {
                    if ($ekskulIds->isNotEmpty()) {
                        $q->orWhereIn('ekskul_id', $ekskulIds);
                    }
                    if ($seniIds->isNotEmpty()) {
                        $q->orWhereIn('senibudaya_id', $seniIds);
                    }
                })
                ->orderBy('jam_mulai')
                ->get();
        }

        foreach ($jadwals as $jadwal) {
            $jadwal->lokasi_display = KegiatanSupport::resolveLokasi($jadwal->kegiatan, $jadwal);
        }

        $jadwalsByDay = $jadwals->groupBy('hari');

        $conflicts = [];
        if ($user->role === 'Siswa') {
            foreach ($days as $day) {
                $dayItems = ($jadwalsByDay->get($day) ?? collect())->values();
                for ($i = 0; $i < $dayItems->count(); $i++) {
                    for ($j = $i + 1; $j < $dayItems->count(); $j++) {
                        $a = $dayItems[$i];
                        $b = $dayItems[$j];
                        if ($a->jam_mulai < $b->jam_selesai && $b->jam_mulai < $a->jam_selesai) {
                            $namaA = $a->kegiatan_nama ?? 'Kegiatan';
                            $namaB = $b->kegiatan_nama ?? 'Kegiatan';
                            $conflicts[] = "{$namaA} dan {$namaB} dijadwalkan pada jam yang hampir bersamaan di hari {$day}.";
                        }
                    }
                }
            }
        }

        $activeDay = $request->query('hari');
        if (!in_array($activeDay, $days)) {
            $activeDay = collect($days)->first(fn ($d) => ($jadwalsByDay->get($d)?->count() ?? 0) > 0) ?? 'Senin';
        }

        $hasEnrolled = ($ekskulIds->count() + $seniIds->count()) > 0;

        return view('schedule.index', compact('days', 'jadwalsByDay', 'conflicts', 'activeDay', 'hasEnrolled'));
    }
}
