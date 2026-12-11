<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pembina;
use App\Models\Pengumuman;
use App\Support\KegiatanSupport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk mengelola pengumuman umum maupun khusus ekstrakurikuler / seni budaya (Admin & Pembina).
 */
class PengumumanController extends Controller
{
    /**
     * Menampilkan daftar pengumuman beserta filter pencarian, target kegiatan, level prioritas, dan statistiknya.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $ekskulFilter = (string) $request->query('ekskul_id', '');
        $levelFilter = (string) $request->query('level', '');

        $query = Pengumuman::with(['ekstrakurikuler', 'senibudaya', 'admin', 'pembina'])
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        if ($ekskulFilter === 'umum') {
            $query->whereNull('ekskul_id')->whereNull('senibudaya_id');
        } elseif ($ekskulFilter !== '') {
            $parsed = KegiatanSupport::parseKey($ekskulFilter);
            if ($parsed) {
                $query->where($parsed['column'], $parsed['id']);
            }
        }

        if (in_array($levelFilter, ['Biasa', 'Penting', 'Mendesak'], true)) {
            $query->where('level', $levelFilter);
        }

        $pengumumans = $query->get();
        $ekstrakurikulers = KegiatanSupport::combined()
            ->sortBy('nama_ekskul', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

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
        $validated = $this->validatePengumuman($request);
        $user = Auth::user();
        $validated['admin_id'] = $user instanceof Admin ? $user->id : null;
        $validated['pembina_id'] = $user instanceof Pembina ? $user->id : null;

        Pengumuman::create($validated);

        return back()->with('success', 'Pengumuman berhasil ditambahkan!');
    }

    /**
     * Memperbarui isi, target kegiatan, dan level prioritas pengumuman.
     */
    public function update(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $validated = $this->validatePengumuman($request);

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

    /**
     * Memvalidasi input pengumuman dan memetakan target kegiatan (Umum / Ekstrakurikuler / Seni & Budaya).
     */
    private function validatePengumuman(Request $request): array
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'kegiatan_key' => 'nullable|string',
            'ekskul_id' => 'nullable',
            'level' => 'required|in:Biasa,Penting,Mendesak',
            'isi' => 'required|string',
        ]);

        $rawTarget = $validated['kegiatan_key'] ?? $validated['ekskul_id'] ?? null;
        $ekskulId = null;
        $senibudayaId = null;

        if ($rawTarget !== null && $rawTarget !== '') {
            $parsed = KegiatanSupport::parseKey((string) $rawTarget);
            if ($parsed) {
                $targetModel = KegiatanSupport::findOrFail($parsed['type'], $parsed['id']);
                if ($parsed['type'] === 'senibudaya') {
                    $senibudayaId = $targetModel->id;
                } else {
                    $ekskulId = $targetModel->id;
                }
            }
        }

        return [
            'judul' => $validated['judul'],
            'ekskul_id' => $ekskulId,
            'senibudaya_id' => $senibudayaId,
            'level' => $validated['level'],
            'isi' => $validated['isi'],
        ];
    }
}
