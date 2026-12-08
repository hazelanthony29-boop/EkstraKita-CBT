<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;

/**
 * Controller untuk mengelola dashboard pembina dan persetujuan pengajuan anggota ekstrakurikuler.
 */
class PembinaDashboardController extends Controller
{
    /**
     * Menampilkan daftar pengajuan pendaftaran siswa beserta ringkasan statistik dan filter status/ekskul/pencarian.
     */
    public function index(Request $request)
    {
        $pembina = Auth::user();
        // Validasi nilai filter status agar hanya menerima nilai yang diizinkan
        $statusFilter = $request->query('status', 'Menunggu');
        if (!in_array($statusFilter, ['Menunggu', 'Diterima', 'Ditolak', 'Semua'])) {
            $statusFilter = 'Menunggu';
        }

        $ekskuls = Ekstrakurikuler::orderBy('nama_ekskul')->get();

        // Hitung ringkasan jumlah kegiatan dan status pengajuan pendaftaran
        $totalKegiatan = $ekskuls->count();
        $totalMenunggu = Pendaftaran::where('status', 'Menunggu')->count();
        $totalDiterima = Pendaftaran::where('status', 'Diterima')->count();

        $query = Pendaftaran::with(['siswa', 'ekstrakurikuler'])
            ->latest();

        if ($statusFilter !== 'Semua') {
            $query->where('status', $statusFilter);
        }

        if ($request->filled('ekskul_id')) {
            $query->where('ekskul_id', $request->ekskul_id);
        }

        // Filter berdasarkan nama atau NIS siswa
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
        $pendaftaran = Pendaftaran::with(['siswa', 'ekstrakurikuler'])->findOrFail($id);
        $pendaftaran->update(['status' => 'Diterima']);

        return back()->with('success', "Pendaftaran {$pendaftaran->siswa->name} untuk {$pendaftaran->ekstrakurikuler->nama_ekskul} telah diterima!");
    }

    /**
     * Menolak pengajuan pendaftaran siswa (mengubah status menjadi Ditolak).
     */
    public function reject($id)
    {
        $pendaftaran = Pendaftaran::with(['siswa', 'ekstrakurikuler'])->findOrFail($id);
        $pendaftaran->update(['status' => 'Ditolak']);

        return back()->with('success', "Pendaftaran {$pendaftaran->siswa->name} untuk {$pendaftaran->ekstrakurikuler->nama_ekskul} telah ditolak.");
    }
}
