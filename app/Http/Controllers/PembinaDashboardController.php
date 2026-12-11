<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Support\KegiatanSupport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk mengelola dashboard pembina dan persetujuan pengajuan anggota ekstrakurikuler & seni budaya.
 */
class PembinaDashboardController extends Controller
{
    /**
     * Menampilkan daftar pengajuan pendaftaran siswa beserta ringkasan statistik dan filter status/kegiatan/pencarian.
     */
    public function index(Request $request)
    {
        $pembina = Auth::user();
        $isAdmin = $pembina->role === 'Admin';

        $statusFilter = $request->query('status', 'Menunggu');
        if (!in_array($statusFilter, ['Menunggu', 'Diterima', 'Ditolak', 'Semua'])) {
            $statusFilter = 'Menunggu';
        }

        $ekskuls = KegiatanSupport::combined()
            ->when(!$isAdmin, fn ($c) => $c->where('pembina_id', $pembina->id))
            ->sortBy('nama_ekskul', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $ownedEkskulIds = $ekskuls->where('kegiatan_type', 'ekstrakurikuler')->pluck('id')->values();
        $ownedSeniIds = $ekskuls->where('kegiatan_type', 'senibudaya')->pluck('id')->values();

        $baseQuery = Pendaftaran::query();
        if (!$isAdmin) {
            $this->applyOwnershipScope($baseQuery, $ownedEkskulIds, $ownedSeniIds);
        }

        $totalKegiatan = $ekskuls->count();
        $totalMenunggu = (clone $baseQuery)->where('status', 'Menunggu')->count();
        $totalDiterima = (clone $baseQuery)->where('status', 'Diterima')->count();

        $query = (clone $baseQuery)
            ->with(['siswa', 'ekstrakurikuler', 'senibudaya'])
            ->latest();

        if ($statusFilter !== 'Semua') {
            $query->where('status', $statusFilter);
        }

        if ($request->filled('ekskul_id')) {
            $parsed = KegiatanSupport::parseKey((string) $request->ekskul_id);
            if ($parsed) {
                if (!$isAdmin) {
                    $ownsRequested = $ekskuls->contains(
                        fn ($item) => $item->kegiatan_key === ($parsed['type'] === 'senibudaya' ? 'senibudaya:' : 'ekskul:') . $parsed['id']
                    );
                    if (!$ownsRequested) {
                        abort(403, 'Anda tidak memiliki akses ke pengajuan kegiatan ini.');
                    }
                }
                $query->where($parsed['column'], $parsed['id']);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip_nis', 'like', "%{$search}%");
            });
        }

        $pendaftarans = $query->get();

        return view('pembina.dashboard', compact(
            'pembina',
            'ekskuls',
            'pendaftarans',
            'statusFilter',
            'totalKegiatan',
            'totalMenunggu',
            'totalDiterima'
        ));
    }

    /**
     * Menyetujui pengajuan pendaftaran siswa (mengubah status menjadi Diterima).
     */
    public function approve($id)
    {
        $pendaftaran = Pendaftaran::with(['siswa', 'ekstrakurikuler', 'senibudaya'])->findOrFail($id);
        $this->authorizePendaftaran($pendaftaran);
        $pendaftaran->update(['status' => 'Diterima']);

        return back()->with('success', "Pendaftaran {$pendaftaran->siswa->name} untuk {$pendaftaran->kegiatan_nama} telah diterima!");
    }

    /**
     * Menolak pengajuan pendaftaran siswa (mengubah status menjadi Ditolak).
     */
    public function reject($id)
    {
        $pendaftaran = Pendaftaran::with(['siswa', 'ekstrakurikuler', 'senibudaya'])->findOrFail($id);
        $this->authorizePendaftaran($pendaftaran);
        $pendaftaran->update(['status' => 'Ditolak']);

        return back()->with('success', "Pendaftaran {$pendaftaran->siswa->name} untuk {$pendaftaran->kegiatan_nama} telah ditolak.");
    }

    /**
     * Membatasi query pendaftaran agar Pembina hanya melihat kegiatan yang dibinanya.
     */
    private function applyOwnershipScope($query, $ownedEkskulIds, $ownedSeniIds): void
    {
        $query->where(function ($q) use ($ownedEkskulIds, $ownedSeniIds) {
            if ($ownedEkskulIds->isNotEmpty()) {
                $q->orWhereIn('ekskul_id', $ownedEkskulIds);
            }
            if ($ownedSeniIds->isNotEmpty()) {
                $q->orWhereIn('senibudaya_id', $ownedSeniIds);
            }
            if ($ownedEkskulIds->isEmpty() && $ownedSeniIds->isEmpty()) {
                $q->whereRaw('1 = 0');
            }
        });
    }

    /**
     * Memastikan Pembina hanya dapat memproses pendaftaran untuk kegiatan yang dibinanya.
     */
    private function authorizePendaftaran(Pendaftaran $pendaftaran): void
    {
        $user = Auth::user();
        if ($user->role !== 'Admin' && $pendaftaran->kegiatan?->pembina_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk memproses pendaftaran kegiatan ini.');
        }
    }
}
