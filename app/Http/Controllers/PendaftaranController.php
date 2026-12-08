<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;

/**
 * Controller untuk menangani alur pendaftaran ekstrakurikuler oleh siswa.
 */
class PendaftaranController extends Controller
{
    /**
     * Menampilkan form pendaftaran beserta peta kategori, hari terdaftar, dan ekskul yang pernah ditolak.
     */
    public function create()
    {
        $user = auth()->user();

        $ekskuls = Ekstrakurikuler::with('jadwals')->orderBy('nama_ekskul')->get();

        $userPendaftarans = Pendaftaran::with('ekstrakurikuler.jadwals')
            ->where('siswa_id', $user->id)
            ->whereIn('status', ['Menunggu', 'Diterima'])
            ->get();

        // Peta kategori => ['nama' => ..., 'status' => ...] & hari => nama ekskul yang aktif/menunggu
        $registeredCategories = [];
        $registeredDays = [];
        foreach ($userPendaftarans as $daftar) {
            if ($daftar->ekstrakurikuler) {
                $registeredCategories[$daftar->ekstrakurikuler->kategori] = [
                    'nama' => $daftar->ekstrakurikuler->nama_ekskul,
                    'status' => $daftar->status,
                ];
                foreach ($daftar->ekstrakurikuler->jadwals as $jadwal) {
                    $registeredDays[$jadwal->hari] = $daftar->ekstrakurikuler->nama_ekskul;
                }
            }
        }

        $rejectedEkskulIds = Pendaftaran::where('siswa_id', $user->id)
            ->where('status', 'Ditolak')
            ->pluck('ekskul_id')
            ->toArray();

        return view('siswa.pendaftaran', compact('user', 'ekskuls', 'registeredCategories', 'registeredDays', 'rejectedEkskulIds'));
    }

    /**
     * Memvalidasi dan menyimpan pengajuan pendaftaran ekstrakurikuler siswa.
     * Menerapkan aturan: tidak boleh daftar ganda, maksimal 1 per kategori, dan tidak boleh bentrok hari.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nip_nis' => 'required|string|max:50',
            'kelas' => 'required|in:X,XI,XII',
            'jurusan' => 'required|in:KLN,MPLB,HTL,PMN,TJKT,PPLG,DKV',
            'nomor_rombel' => 'required|in:1,2,3,4',
            'ekskul_id' => 'required|exists:ekstrakurikuler,id',
            'persetujuan' => 'accepted'
        ]);

        $user = auth()->user();
        $ekskul = Ekstrakurikuler::with('jadwals')->findOrFail($request->ekskul_id);

        $rombel = "{$request->jurusan} {$request->kelas}-{$request->nomor_rombel}";

        // Cek jika sudah daftar (Menunggu/Diterima) atau pernah ditolak di ekskul yang sama
        $existingSame = Pendaftaran::where('siswa_id', $user->id)
            ->where('ekskul_id', $ekskul->id)
            ->first();

        if ($existingSame) {
            $msg = $existingSame->status === 'Ditolak'
                ? "Pengajuan kamu untuk {$ekskul->nama_ekskul} sebelumnya ditolak oleh pembina. Silakan pilih kegiatan lain."
                : "Kamu sudah mendaftar di kegiatan {$ekskul->nama_ekskul} (Status: {$existingSame->status}).";

            return back()->withInput()->withErrors(['ekskul_id' => $msg]);
        }

        // Cek batas 1 kegiatan aktif/menunggu per kategori (1 Ekstrakurikuler & 1 Seni & Budaya)
        $existingCategory = Pendaftaran::with('ekstrakurikuler')
            ->where('siswa_id', $user->id)
            ->whereIn('status', ['Menunggu', 'Diterima'])
            ->whereHas('ekstrakurikuler', function ($q) use ($ekskul) {
                $q->where('kategori', $ekskul->kategori);
            })
            ->first();

        if ($existingCategory) {
            return back()->withInput()->withErrors([
                'ekskul_id' => "Kamu sudah memiliki pengajuan/keanggotaan di kategori {$ekskul->kategori} ({$existingCategory->ekstrakurikuler->nama_ekskul} - {$existingCategory->status}). Setiap siswa hanya diperbolehkan memilih 1 Ekstrakurikuler dan 1 Seni & Budaya."
            ]);
        }

        // Cek bentrok hari dengan kegiatan aktif/menunggu yang diikuti siswa
        $chosenDays = $ekskul->jadwals->pluck('hari')->unique()->toArray();
        $existingPendaftarans = Pendaftaran::with('ekstrakurikuler.jadwals')
            ->where('siswa_id', $user->id)
            ->whereIn('status', ['Menunggu', 'Diterima'])
            ->get();

        foreach ($existingPendaftarans as $daftar) {
            $existingEkskul = $daftar->ekstrakurikuler;
            if (!$existingEkskul) {
                continue;
            }
            $existingDays = $existingEkskul->jadwals->pluck('hari')->unique()->toArray();
            $conflictingDays = array_values(array_intersect($chosenDays, $existingDays));

            if (!empty($conflictingDays)) {
                $hariBentrok = implode(', ', $conflictingDays);
                return back()->withInput()->withErrors([
                    'ekskul_id' => "Jadwal {$ekskul->nama_ekskul} tidak dapat dipilih karena jatuh pada hari yang sama ({$hariBentrok}) dengan kegiatan {$existingEkskul->nama_ekskul} yang sudah kamu ajukan/ikuti."
                ]);
            }
        }

        // Simpan pembaruan biodata siswa dan buat pengajuan pendaftaran secara atomik dalam transaksi DB
        DB::transaction(function () use ($user, $request, $rombel, $ekskul) {
            $user->update([
                'name' => $request->name,
                'nip_nis' => $request->nip_nis,
                'kelas' => $request->kelas,
                'rombel' => $rombel,
            ]);

            Pendaftaran::create([
                'siswa_id' => $user->id,
                'ekskul_id' => $ekskul->id,
                'tanggal_daftar' => now()->toDateString(),
                'status' => 'Menunggu',
            ]);
        });

        return redirect()->route('siswa.dashboard')->with('success', 'Pendaftaran berhasil diajukan, menunggu persetujuan pembina.');
    }
}
