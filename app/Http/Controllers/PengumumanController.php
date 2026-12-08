<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk mengelola pengumuman umum maupun khusus ekstrakurikuler (Admin & Pembina).
 */
class PengumumanController extends Controller
{
    /**
     * Menampilkan daftar pengumuman beserta filter pencarian, target ekskul, level prioritas, dan statistiknya.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $ekskulFilter = $request->query('ekskul_id', '');
        $levelFilter = $request->query('level', '');

        $query = Pengumuman::with(['ekstrakurikuler', 'pembuat'])
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        // Filter target pengumuman: 'umum' (ekskul_id null) atau ID ekskul tertentu
        if ($ekskulFilter === 'umum') {
            $query->whereNull('ekskul_id');
        } elseif ($ekskulFilter !== '' && is_numeric($ekskulFilter)) {
            $query->where('ekskul_id', (int) $ekskulFilter);
        }

        if (in_array($levelFilter, ['Biasa', 'Penting', 'Mendesak'], true)) {
            $query->where('level', $levelFilter);
        }

        $pengumumans = $query->get();
        $ekstrakurikulers = Ekstrakurikuler::orderBy('nama_ekskul')->get();

        // Hitung ringkasan jumlah pengumuman berdasarkan tingkat prioritas
        $stats = [
            'total' => Pengumuman::count(),
            'mendesak' => Pengumuman::where('level', 'Mendesak')->count(),
            'penting' => Pengumuman::where('level', 'Penting')->count(),
            'biasa' => Pengumuman::where('level', 'Biasa')->count(),
        ];

        return view('pengumuman.index', compact(
            'pengumumans',
            'ekstrakurikulers',
            'stats',
            'search',
            'ekskulFilter',
            'levelFilter'
        ));
    }

    /**
     * Menyimpan pengumuman baru ke database dengan ID pembuat dari user yang sedang login.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'ekskul_id' => 'nullable|exists:ekstrakurikuler,id',
            'level' => 'required|in:Biasa,Penting,Mendesak',
            'isi' => 'required|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['ekskul_id'] = $validated['ekskul_id'] ?: null;

        Pengumuman::create($validated);

        return back()->with('success', 'Pengumuman berhasil ditambahkan!');
    }

    /**
     * Memperbarui isi, target ekskul, dan level prioritas pengumuman.
     */
    public function update(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'ekskul_id' => 'nullable|exists:ekstrakurikuler,id',
            'level' => 'required|in:Biasa,Penting,Mendesak',
            'isi' => 'required|string',
        ]);

        $validated['ekskul_id'] = $validated['ekskul_id'] ?: null;

        $pengumuman->update($validated);

        return back()->with('success', 'Pengumuman berhasil diperbarui!');
    }

    /**
     * Menghapus pengumuman dari database.
     */
    public function destroy($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus!');
    }
}
