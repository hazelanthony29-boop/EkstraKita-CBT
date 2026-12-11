<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Pembina;
use App\Models\Ruangan;
use App\Models\SeniBudaya;
use App\Support\KegiatanSupport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Controller untuk mengelola data kegiatan ekstrakurikuler dan seni budaya, jadwal utama, ruangan, dan pembina.
 */
class KelolaKegiatanController extends Controller
{
    /**
     * Menampilkan daftar kegiatan ekstrakurikuler & seni budaya beserta ringkasan jadwal, lokasi, jumlah anggota, dan daftar pembina.
     */
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $kategoriFilter = in_array($kategori, ['Ekstrakurikuler', 'Seni & Budaya'], true) ? $kategori : null;

        $kegiatans = KegiatanSupport::combined(['jadwals.ruangan', 'pembina', 'ruangan'], true, $kategoriFilter)
            ->sortBy('nama_ekskul', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        foreach ($kegiatans as $ekskul) {
            if ($ekskul->jadwals->count() > 0) {
                $days = $ekskul->jadwals->pluck('hari')->unique()->toArray();
                $firstJadwal = $ekskul->jadwals->first();
                $jamMulai = \Carbon\Carbon::parse($firstJadwal->jam_mulai)->format('H.i');
                $ekskul->jadwal_summary = implode(' & ', $days) . ', ' . $jamMulai;
                $ekskul->primary_hari = $firstJadwal->hari;
                $ekskul->primary_jam_mulai = \Carbon\Carbon::parse($firstJadwal->jam_mulai)->format('H:i');
                $ekskul->primary_jam_selesai = \Carbon\Carbon::parse($firstJadwal->jam_selesai)->format('H:i');
            } else {
                $ekskul->jadwal_summary = 'Belum diatur';
                $ekskul->primary_hari = 'Senin';
                $ekskul->primary_jam_mulai = '16:15';
                $ekskul->primary_jam_selesai = '17:30';
            }

            $ekskul->lokasi_display = KegiatanSupport::resolveLokasi($ekskul, $ekskul->jadwals->first());
        }

        $pembinas = Pembina::orderBy('name')->get();

        return view('kelola-kegiatan.index', compact('kegiatans', 'kategori', 'pembinas'));
    }

    /**
     * Menyimpan kegiatan baru (ke tabel ekstrakurikuler atau senibudaya) beserta ruangan dan jadwal latihan awalnya.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ekskul' => 'required|string|max:100',
            'kategori' => 'required|in:Ekstrakurikuler,Seni & Budaya',
            'deskripsi' => 'nullable|string',
            'pembina_id' => 'nullable|exists:pembina,id',
            'lokasi' => 'required|string|max:100',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'foto' => 'nullable|image|max:2048',
        ]);

        $ruangan = Ruangan::firstOrCreate(
            ['nama_ruangan' => $validated['lokasi']],
            ['kode_ruangan' => strtoupper(Str::slug($validated['lokasi'], '_')), 'lokasi' => $validated['lokasi']]
        );

        $isSeni = $validated['kategori'] === 'Seni & Budaya';
        $logoPath = $isSeni ? '/images/kegiatan/seni-teater.jpg' : '/images/kegiatan/band.jpg';

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = Str::slug($validated['nama_ekskul']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/kegiatan'), $filename);
            $logoPath = '/images/kegiatan/' . $filename;
        }

        $defaultPembinaId = auth()->user()?->role === 'Pembina' ? auth()->id() : null;

        if ($isSeni) {
            $kegiatan = SeniBudaya::create([
                'nama_senibudaya' => $validated['nama_ekskul'],
                'deskripsi' => $validated['deskripsi'] ?? ('Kegiatan ' . $validated['nama_ekskul']),
                'pembina_id' => $validated['pembina_id'] ?? $defaultPembinaId,
                'ruangan_id' => $ruangan->id,
                'logo' => $logoPath,
            ]);
            $fkColumn = 'senibudaya_id';
        } else {
            $kegiatan = Ekstrakurikuler::create([
                'nama_ekskul' => $validated['nama_ekskul'],
                'deskripsi' => $validated['deskripsi'] ?? ('Kegiatan ' . $validated['nama_ekskul']),
                'pembina_id' => $validated['pembina_id'] ?? $defaultPembinaId,
                'ruangan_id' => $ruangan->id,
                'logo' => $logoPath,
            ]);
            $fkColumn = 'ekskul_id';
        }

        Jadwal::create([
            $fkColumn => $kegiatan->id,
            'nama_kegiatan' => 'Latihan ' . $validated['nama_ekskul'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'] . ':00',
            'jam_selesai' => $validated['jam_selesai'] . ':00',
            'ruangan_id' => $ruangan->id,
        ]);

        return back()->with('success', "Kegiatan {$validated['nama_ekskul']} berhasil ditambahkan!");
    }

    /**
     * Memperbarui data kegiatan, foto, ruangan, serta jadwal latihan pertamanya (mendukung perpindahan antar tabel jika kategori diubah).
     */
    public function update(Request $request, $id)
    {
        $sourceType = $request->input('kegiatan_type', $request->query('type', 'ekstrakurikuler')) === 'senibudaya'
            ? 'senibudaya'
            : 'ekstrakurikuler';

        $kegiatan = $sourceType === 'senibudaya'
            ? SeniBudaya::findOrFail($id)
            : Ekstrakurikuler::findOrFail($id);

        $validated = $request->validate([
            'nama_ekskul' => 'required|string|max:100',
            'kategori' => 'required|in:Ekstrakurikuler,Seni & Budaya',
            'deskripsi' => 'nullable|string',
            'pembina_id' => 'nullable|exists:pembina,id',
            'lokasi' => 'required|string|max:100',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'foto' => 'nullable|image|max:2048',
        ]);

        $ruangan = Ruangan::firstOrCreate(
            ['nama_ruangan' => $validated['lokasi']],
            ['kode_ruangan' => strtoupper(Str::slug($validated['lokasi'], '_')), 'lokasi' => $validated['lokasi']]
        );

        $logoPath = $kegiatan->logo;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = Str::slug($validated['nama_ekskul']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/kegiatan'), $filename);
            $logoPath = '/images/kegiatan/' . $filename;
        }

        $targetType = $validated['kategori'] === 'Seni & Budaya' ? 'senibudaya' : 'ekstrakurikuler';

        if ($sourceType === $targetType) {
            $nameCol = $targetType === 'senibudaya' ? 'nama_senibudaya' : 'nama_ekskul';
            $kegiatan->update([
                $nameCol => $validated['nama_ekskul'],
                'deskripsi' => $validated['deskripsi'],
                'pembina_id' => $validated['pembina_id'],
                'ruangan_id' => $ruangan->id,
                'logo' => $logoPath,
            ]);

            $fkColumn = $targetType === 'senibudaya' ? 'senibudaya_id' : 'ekskul_id';
            $firstJadwal = $kegiatan->jadwals()->first();
            if ($firstJadwal) {
                $firstJadwal->update([
                    'hari' => $validated['hari'],
                    'jam_mulai' => $validated['jam_mulai'] . ':00',
                    'jam_selesai' => $validated['jam_selesai'] . ':00',
                    'ruangan_id' => $ruangan->id,
                ]);
            } else {
                Jadwal::create([
                    $fkColumn => $kegiatan->id,
                    'nama_kegiatan' => 'Latihan ' . $validated['nama_ekskul'],
                    'hari' => $validated['hari'],
                    'jam_mulai' => $validated['jam_mulai'] . ':00',
                    'jam_selesai' => $validated['jam_selesai'] . ':00',
                    'ruangan_id' => $ruangan->id,
                ]);
            }
        } else {
            // Pindahkan record beserta relasinya saat tipe berubah antara Ekstrakurikuler dan Seni & Budaya
            DB::transaction(function () use ($kegiatan, $sourceType, $targetType, $validated, $ruangan, $logoPath) {
                $targetModel = $targetType === 'senibudaya' ? SeniBudaya::class : Ekstrakurikuler::class;
                $targetNameCol = $targetType === 'senibudaya' ? 'nama_senibudaya' : 'nama_ekskul';
                $oldFk = $sourceType === 'senibudaya' ? 'senibudaya_id' : 'ekskul_id';
                $newFk = $targetType === 'senibudaya' ? 'senibudaya_id' : 'ekskul_id';

                $newRecord = $targetModel::create([
                    $targetNameCol => $validated['nama_ekskul'],
                    'deskripsi' => $validated['deskripsi'],
                    'pembina_id' => $validated['pembina_id'],
                    'ruangan_id' => $ruangan->id,
                    'logo' => $logoPath,
                ]);

                DB::table('pendaftaran')->where($oldFk, $kegiatan->id)->update([$newFk => $newRecord->id, $oldFk => null]);
                DB::table('jadwal')->where($oldFk, $kegiatan->id)->update([$newFk => $newRecord->id, $oldFk => null]);
                DB::table('pengumuman')->where($oldFk, $kegiatan->id)->update([$newFk => $newRecord->id, $oldFk => null]);
                DB::table('log_pendaftaran')->where($oldFk, $kegiatan->id)->update([$newFk => $newRecord->id, $oldFk => null]);

                $firstJadwal = $newRecord->jadwals()->first();
                if ($firstJadwal) {
                    $firstJadwal->update([
                        'hari' => $validated['hari'],
                        'jam_mulai' => $validated['jam_mulai'] . ':00',
                        'jam_selesai' => $validated['jam_selesai'] . ':00',
                        'ruangan_id' => $ruangan->id,
                    ]);
                }

                $kegiatan->delete();
            });
        }

        return back()->with('success', "Kegiatan {$validated['nama_ekskul']} berhasil diperbarui!");
    }

    /**
     * Menghapus data kegiatan ekstrakurikuler atau seni budaya dari database.
     */
    public function destroy(Request $request, $id)
    {
        $type = $request->input('kegiatan_type', $request->query('type', 'ekstrakurikuler')) === 'senibudaya'
            ? 'senibudaya'
            : 'ekstrakurikuler';

        $kegiatan = $type === 'senibudaya'
            ? SeniBudaya::findOrFail($id)
            : Ekstrakurikuler::findOrFail($id);

        $nama = KegiatanSupport::nama($kegiatan);
        $kegiatan->delete();

        return back()->with('success', "Kegiatan {$nama} berhasil dihapus.");
    }
}
