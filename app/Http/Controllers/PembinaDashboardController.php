<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;

class PembinaDashboardController extends Controller
{
    public function index(Request $request)
    {
        $pembina = Auth::user();
        $statusFilter = $request->query('status', 'Menunggu');
        if (!in_array($statusFilter, ['Menunggu', 'Diterima', 'Ditolak', 'Semua'])) {
            $statusFilter = 'Menunggu';
        }

        $ekskuls = Ekstrakurikuler::orderBy('nama_ekskul')->get();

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

    public function approve($id)
    {
        $pendaftaran = Pendaftaran::with(['siswa', 'ekstrakurikuler'])->findOrFail($id);
        $pendaftaran->update(['status' => 'Diterima']);

        return back()->with('success', "Pendaftaran {$pendaftaran->siswa->name} untuk {$pendaftaran->ekstrakurikuler->nama_ekskul} telah diterima!");
    }

    public function reject($id)
    {
        $pendaftaran = Pendaftaran::with(['siswa', 'ekstrakurikuler'])->findOrFail($id);
        $pendaftaran->update(['status' => 'Ditolak']);

        return back()->with('success', "Pendaftaran {$pendaftaran->siswa->name} untuk {$pendaftaran->ekstrakurikuler->nama_ekskul} telah ditolak.");
    }
}
