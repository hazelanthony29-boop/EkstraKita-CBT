<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\Ruangan;
use App\Models\User;

/**
 * Controller untuk mengelola data kegiatan ekstrakurikuler, jadwal utama, ruangan, dan pembina.
 */
class KelolaKegiatanController extends Controller
{
    /**
     * Menampilkan daftar kegiatan ekstrakurikuler beserta ringkasan jadwal, lokasi, jumlah anggota, dan daftar pembina.
     */
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');

        $query = Ekstrakurikuler::with(['jadwals.ruangan', 'pembina', 'ruangan'])
            ->withCount(['pendaftarans' => fn ($q) => $q->where('status', 'Diterima')])
            ->orderBy('id');

        if ($kategori && in_array($kategori, ['Ekstrakurikuler', 'Seni & Budaya'])) {
            $query->where('kategori', $kategori);
        }

        $kegiatans = $query->get();

        // Susun ringkasan jadwal utama dan lokasi tampil untuk setiap kegiatan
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

            $ekskul->lokasi_display = $ekskul->ruangan?->nama_ruangan
                ?? $ekskul->jadwals->first()?->ruangan?->nama_ruangan
                ?? match (true) {
                    in_array($ekskul->nama_ekskul, ['Futsal', 'Basket', 'Bola Voli', 'Sepak Bola', 'Paskibra']) => 'Lapangan Olahraga Sekolah',
                    in_array($ekskul->nama_ekskul, ['Bulu Tangkis', 'Tenis Meja', 'Karate', 'Taekwondo', 'Pencak Silat']) => 'GOR / Aula Sekolah',
                    in_array($ekskul->nama_ekskul, ['Seni Tari', 'Seni Teater', 'Seni Suara', 'Angklung', 'Gamelan', 'Perkusi', 'Seni Musik Modern', 'Band']) => 'Ruang Seni & Budaya',
                    default => 'Ruang Kegiatan Sekolah',
                };
        }

        $pembinas = User::whereIn('role', ['Pembina', 'Admin'])->orderBy('name')->get();

        return view('kelola-kegiatan.index', compact('kegiatans', 'kategori', 'pembinas'));
    }

    /**
     * Menyimpan kegiatan ekstrakurikuler baru beserta master ruangan (jika belum ada) dan jadwal latihan awalnya.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ekskul' => 'required|string|max:100',
            'kategori' => 'required|in:Ekstrakurikuler,Seni & Budaya',
            'deskripsi' => 'nullable|string',
            'pembina_id' => 'nullable|exists:users,id',
            'lokasi' => 'required|string|max:100',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'foto' => 'nullable|image|max:2048',
        ]);

        // Buat atau gunakan kembali data ruangan berdasarkan nama lokasi yang diinput
        $ruangan = Ruangan::firstOrCreate(
            ['nama_ruangan' => $validated['lokasi']],
            ['kode_ruangan' => strtoupper(Str::slug($validated['lokasi'], '_')), 'lokasi' => $validated['lokasi']]
        );

        // Gunakan gambar default sesuai kategori jika admin/pembina tidak mengunggah foto
        $logoPath = $validated['kategori'] === 'Ekstrakurikuler'
            ? '/images/kegiatan/band.jpg'
            : '/images/kegiatan/seni-teater.jpg';

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = Str::slug($validated['nama_ekskul']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/kegiatan'), $filename);
            $logoPath = '/images/kegiatan/' . $filename;
        }

        $ekskul = Ekstrakurikuler::create([
            'nama_ekskul' => $validated['nama_ekskul'],
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'] ?? ('Kegiatan ' . $validated['nama_ekskul']),
            'pembina_id' => $validated['pembina_id'] ?? auth()->id(),
            'ruangan_id' => $ruangan->id,
            'logo' => $logoPath,
        ]);

        Jadwal::create([
            'ekskul_id' => $ekskul->id,
            'nama_kegiatan' => 'Latihan ' . $validated['nama_ekskul'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'] . ':00',
            'jam_selesai' => $validated['jam_selesai'] . ':00',
            'ruangan_id' => $ruangan->id,
        ]);

        return back()->with('success', "Kegiatan {$ekskul->nama_ekskul} berhasil ditambahkan!");
    }

    /**
     * Memperbarui data kegiatan ekstrakurikuler, foto, ruangan, serta jadwal latihan pertamanya.
     */
    public function update(Request $request, $id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);

        $validated = $request->validate([
            'nama_ekskul' => 'required|string|max:100',
            'kategori' => 'required|in:Ekstrakurikuler,Seni & Budaya',
            'deskripsi' => 'nullable|string',
            'pembina_id' => 'nullable|exists:users,id',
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

        $logoPath = $ekskul->logo;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = Str::slug($validated['nama_ekskul']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/kegiatan'), $filename);
            $logoPath = '/images/kegiatan/' . $filename;
        }

        $ekskul->update([
            'nama_ekskul' => $validated['nama_ekskul'],
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'pembina_id' => $validated['pembina_id'],
            'ruangan_id' => $ruangan->id,
            'logo' => $logoPath,
        ]);

        // Perbarui jadwal pertama jika sudah ada, atau buat jadwal baru jika belum tersedia
        $firstJadwal = $ekskul->jadwals()->first();
        if ($firstJadwal) {
            $firstJadwal->update([
                'hari' => $validated['hari'],
                'jam_mulai' => $validated['jam_mulai'] . ':00',
                'jam_selesai' => $validated['jam_selesai'] . ':00',
                'ruangan_id' => $ruangan->id,
            ]);
        } else {
            Jadwal::create([
                'ekskul_id' => $ekskul->id,
                'nama_kegiatan' => 'Latihan ' . $validated['nama_ekskul'],
                'hari' => $validated['hari'],
                'jam_mulai' => $validated['jam_mulai'] . ':00',
                'jam_selesai' => $validated['jam_selesai'] . ':00',
                'ruangan_id' => $ruangan->id,
            ]);
        }

        return back()->with('success', "Kegiatan {$ekskul->nama_ekskul} berhasil diperbarui!");
    }

    /**
     * Menghapus data kegiatan ekstrakurikuler dari database.
     */
    public function destroy($id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);
        $nama = $ekskul->nama_ekskul;
        $ekskul->delete();

        return back()->with('success', "Kegiatan {$nama} berhasil dihapus.");
    }
}
