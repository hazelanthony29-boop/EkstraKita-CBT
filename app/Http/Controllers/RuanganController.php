<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Controller untuk mengelola data master ruangan kegiatan ekstrakurikuler.
 */
class RuanganController extends Controller
{
    /**
     * Menampilkan daftar master ruangan dengan fitur pencarian dan pengurutan nama.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $sort = $request->query('sort', 'asc') === 'desc' ? 'desc' : 'asc';

        $query = Ruangan::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_ruangan', 'like', "%{$search}%")
                  ->orWhere('kode_ruangan', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $ruangans = $query->orderBy('nama_ruangan', $sort)->get();

        return view('ruangan.index', compact('ruangans', 'search', 'sort'));
    }

    /**
     * Menyimpan data ruangan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string|max:100|unique:ruangan,nama_ruangan',
            'kode_ruangan' => 'nullable|string|max:50',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $ruangan = Ruangan::create($validated);

        return back()->with('success', "Ruangan {$ruangan->nama_ruangan} berhasil ditambahkan!");
    }

    /**
     * Memperbarui data ruangan yang dipilih (dengan pengecualian validasi unik untuk ID terkait).
     */
    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $validated = $request->validate([
            'nama_ruangan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('ruangan', 'nama_ruangan')->ignore($ruangan->id),
            ],
            'kode_ruangan' => 'nullable|string|max:50',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $ruangan->update($validated);

        return back()->with('success', "Ruangan {$ruangan->nama_ruangan} berhasil diperbarui!");
    }

    /**
     * Menghapus data ruangan dari database.
     */
    public function destroy($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        $nama = $ruangan->nama_ruangan;
        $ruangan->delete();

        return back()->with('success', "Ruangan {$nama} berhasil dihapus!");
    }
}
