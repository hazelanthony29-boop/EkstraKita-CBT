<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Support\KegiatanSupport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Controller untuk menangani alur pendaftaran ekstrakurikuler dan seni budaya oleh siswa.
 */
class PendaftaranController extends Controller
{
    /**
     * Menampilkan form pendaftaran beserta peta kategori, hari terdaftar, dan kegiatan yang pernah ditolak.
     */
    public function create()
    {
        $user = auth()->user();

        $ekskuls = KegiatanSupport::combined(['jadwals'])
            ->sortBy('nama_ekskul', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $userPendaftarans = Pendaftaran::with(['ekstrakurikuler.jadwals', 'senibudaya.jadwals'])
            ->where('siswa_id', $user->id)
            ->whereIn('status', ['Menunggu', 'Diterima'])
            ->get();

        $registeredCategories = [];
        $registeredDays = [];
        foreach ($userPendaftarans as $daftar) {
            $kegiatan = $daftar->kegiatan;
            if ($kegiatan) {
                $kategori = $daftar->kegiatan_kategori;
                $registeredCategories[$kategori] = [
                    'nama' => $daftar->kegiatan_nama,
                    'status' => $daftar->status,
                ];
                foreach ($kegiatan->jadwals as $jadwal) {
                    $registeredDays[$jadwal->hari] = $daftar->kegiatan_nama;
                }
            }
        }

        $rejectedKegiatanKeys = Pendaftaran::where('siswa_id', $user->id)
            ->where('status', 'Ditolak')
            ->get()
            ->map(fn ($p) => $p->kegiatan_key)
            ->filter()
            ->values()
            ->toArray();

        return view('siswa.pendaftaran', compact('user', 'ekskuls', 'registeredCategories', 'registeredDays', 'rejectedKegiatanKeys'));
    }

    /**
     * Memvalidasi dan menyimpan pengajuan pendaftaran siswa.
     * Menerapkan aturan: tidak boleh daftar ganda, maksimal 1 Ekstrakurikuler & 1 Seni & Budaya, dan tidak boleh bentrok hari.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nip_nis' => 'required|string|max:50',
            'kelas' => 'required|in:X,XI,XII',
            'jurusan' => 'required|in:KLN,MPLB,HTL,PMN,TJKT,PPLG,DKV',
            'nomor_rombel' => 'required|in:1,2,3,4',
            'kegiatan_key' => 'required_without:ekskul_id|string',
            'ekskul_id' => 'nullable',
            'persetujuan' => 'accepted',
        ]);

        $rawKey = $request->input('kegiatan_key') ?: $request->input('ekskul_id');
        $parsed = KegiatanSupport::parseKey((string) $rawKey);

        if (!$parsed) {
            return back()->withInput()->withErrors(['kegiatan_key' => 'Pilihan kegiatan tidak valid.']);
        }

        $user = auth()->user();
        $kegiatan = KegiatanSupport::findOrFail($parsed['type'], $parsed['id'], ['jadwals']);
        $fkColumn = $parsed['column'];
        $kategoriLabel = $parsed['type'] === 'senibudaya' ? 'Seni & Budaya' : 'Ekstrakurikuler';

        $rombel = "{$request->jurusan} {$request->kelas}-{$request->nomor_rombel}";

        // Cek jika sudah daftar (Menunggu/Diterima) atau pernah ditolak di kegiatan yang sama
        $existingSame = Pendaftaran::where('siswa_id', $user->id)
            ->where($fkColumn, $kegiatan->id)
            ->first();

        if ($existingSame) {
            $msg = $existingSame->status === 'Ditolak'
                ? "Pengajuan kamu untuk {$kegiatan->nama_ekskul} sebelumnya ditolak oleh pembina. Silakan pilih kegiatan lain."
                : "Kamu sudah mendaftar di kegiatan {$kegiatan->nama_ekskul} (Status: {$existingSame->status}).";

            return back()->withInput()->withErrors(['kegiatan_key' => $msg]);
        }

        // Cek batas 1 kegiatan aktif/menunggu per tipe (1 Ekstrakurikuler & 1 Seni & Budaya)
        $existingCategory = Pendaftaran::with(['ekstrakurikuler', 'senibudaya'])
            ->where('siswa_id', $user->id)
            ->whereIn('status', ['Menunggu', 'Diterima'])
            ->whereNotNull($fkColumn)
            ->first();

        if ($existingCategory) {
            return back()->withInput()->withErrors([
                'kegiatan_key' => "Kamu sudah memiliki pengajuan/keanggotaan di kategori {$kategoriLabel} ({$existingCategory->kegiatan_nama} - {$existingCategory->status}). Setiap siswa hanya diperbolehkan memilih 1 Ekstrakurikuler dan 1 Seni & Budaya."
            ]);
        }

        // Cek bentrok hari dengan kegiatan aktif/menunggu yang diikuti siswa
        $chosenDays = $kegiatan->jadwals->pluck('hari')->unique()->toArray();
        $existingPendaftarans = Pendaftaran::with(['ekstrakurikuler.jadwals', 'senibudaya.jadwals'])
            ->where('siswa_id', $user->id)
            ->whereIn('status', ['Menunggu', 'Diterima'])
            ->get();

        foreach ($existingPendaftarans as $daftar) {
            $existingKegiatan = $daftar->kegiatan;
            if (!$existingKegiatan) {
                continue;
            }
            $existingDays = $existingKegiatan->jadwals->pluck('hari')->unique()->toArray();
            $conflictingDays = array_values(array_intersect($chosenDays, $existingDays));

            if (!empty($conflictingDays)) {
                $hariBentrok = implode(', ', $conflictingDays);
                return back()->withInput()->withErrors([
                    'kegiatan_key' => "Jadwal {$kegiatan->nama_ekskul} tidak dapat dipilih karena jatuh pada hari yang sama ({$hariBentrok}) dengan kegiatan {$daftar->kegiatan_nama} yang sudah kamu ajukan/ikuti."
                ]);
            }
        }

        DB::transaction(function () use ($user, $request, $rombel, $fkColumn, $kegiatan) {
            $user->update([
                'name' => $request->name,
                'nis' => $request->nip_nis,
                'kelas' => $request->kelas,
                'rombel' => $rombel,
            ]);

            Pendaftaran::create([
                'siswa_id' => $user->id,
                $fkColumn => $kegiatan->id,
                'tanggal_daftar' => now()->toDateString(),
                'status' => 'Menunggu',
            ]);
        });

        return redirect()->route('siswa.dashboard')->with('success', 'Pendaftaran berhasil diajukan, menunggu persetujuan pembina.');
    }
}
