<?php

namespace App\Support;

use App\Models\Ekstrakurikuler;
use App\Models\Jadwal;
use App\Models\SeniBudaya;
use Illuminate\Support\Collection;

/**
 * Helper terpusat untuk menyeragamkan pengolahan data Ekstrakurikuler dan SeniBudaya.
 */
class KegiatanSupport
{
    /**
     * Memetakan key gabungan ("ekskul:1" atau "senibudaya:2") menjadi tipe, kolom FK, dan ID.
     *
     * @return array{type: string, column: string, id: int}|null
     */
    public static function parseKey(?string $key): ?array
    {
        if ($key === null || $key === '') {
            return null;
        }

        if (str_starts_with($key, 'senibudaya:')) {
            $id = (int) substr($key, strlen('senibudaya:'));
            return $id > 0 ? ['type' => 'senibudaya', 'column' => 'senibudaya_id', 'id' => $id] : null;
        }

        if (str_starts_with($key, 'ekskul:')) {
            $id = (int) substr($key, strlen('ekskul:'));
            return $id > 0 ? ['type' => 'ekstrakurikuler', 'column' => 'ekskul_id', 'id' => $id] : null;
        }

        if (is_numeric($key) && (int) $key > 0) {
            return ['type' => 'ekstrakurikuler', 'column' => 'ekskul_id', 'id' => (int) $key];
        }

        return null;
    }

    /**
     * Mengambil nama kegiatan dari model Ekstrakurikuler atau SeniBudaya.
     */
    public static function nama(Ekstrakurikuler|SeniBudaya|null $kegiatan): string
    {
        if ($kegiatan instanceof Ekstrakurikuler) {
            return $kegiatan->nama_ekskul;
        }

        if ($kegiatan instanceof SeniBudaya) {
            return $kegiatan->nama_senibudaya;
        }

        return '-';
    }

    /**
     * Menambahkan properti tampilan seragam (nama_tampil, kategori_label, kegiatan_type, kegiatan_key) pada model.
     */
    public static function decorate(Ekstrakurikuler|SeniBudaya $item): Ekstrakurikuler|SeniBudaya
    {
        $isSeni = $item instanceof SeniBudaya;
        $item->kegiatan_type = $isSeni ? 'senibudaya' : 'ekstrakurikuler';
        $item->kegiatan_key = ($isSeni ? 'senibudaya:' : 'ekskul:') . $item->id;
        $item->nama_ekskul = $isSeni ? $item->nama_senibudaya : $item->nama_ekskul;
        $item->kategori = $isSeni ? 'Seni & Budaya' : 'Ekstrakurikuler';

        return $item;
    }

    /**
     * Mengambil gabungan seluruh Ekstrakurikuler dan SeniBudaya dengan relasi opsional.
     */
    public static function combined(array $with = [], bool $withAcceptedCount = false, ?string $kategoriFilter = null): Collection
    {
        $items = collect();

        if ($kategoriFilter === null || $kategoriFilter === '' || $kategoriFilter === 'Ekstrakurikuler') {
            $q = Ekstrakurikuler::query();
            if ($with !== []) {
                $q->with($with);
            }
            if ($withAcceptedCount) {
                $q->withCount(['pendaftarans' => fn ($sub) => $sub->where('status', 'Diterima')]);
            }
            $items = $items->concat($q->get()->map(fn ($e) => self::decorate($e)));
        }

        if ($kategoriFilter === null || $kategoriFilter === '' || $kategoriFilter === 'Seni & Budaya') {
            $q = SeniBudaya::query();
            if ($with !== []) {
                $q->with($with);
            }
            if ($withAcceptedCount) {
                $q->withCount(['pendaftarans' => fn ($sub) => $sub->where('status', 'Diterima')]);
            }
            $items = $items->concat($q->get()->map(fn ($s) => self::decorate($s)));
        }

        return $items->values();
    }

    /**
     * Mencari model Ekstrakurikuler atau SeniBudaya berdasarkan tipe dan ID.
     */
    public static function findOrFail(string $type, int $id, array $with = [], bool $withAcceptedCount = false): Ekstrakurikuler|SeniBudaya
    {
        $modelClass = $type === 'senibudaya' ? SeniBudaya::class : Ekstrakurikuler::class;
        $q = $modelClass::query();

        if ($with !== []) {
            $q->with($with);
        }
        if ($withAcceptedCount) {
            $q->withCount(['pendaftarans' => fn ($sub) => $sub->where('status', 'Diterima')]);
        }

        return self::decorate($q->findOrFail($id));
    }

    /**
     * Menentukan nama ruangan atau lokasi fallback kegiatan.
     */
    public static function resolveLokasi(Ekstrakurikuler|SeniBudaya|null $kegiatan, ?Jadwal $jadwal = null): string
    {
        if ($jadwal?->ruangan?->nama_ruangan) {
            return $jadwal->ruangan->nama_ruangan;
        }

        if ($kegiatan?->ruangan?->nama_ruangan) {
            return $kegiatan->ruangan->nama_ruangan;
        }

        $nama = self::nama($kegiatan);

        return match (true) {
            $kegiatan instanceof SeniBudaya => 'Ruang Seni & Budaya',
            in_array($nama, ['Futsal', 'Basket', 'Bola Voli', 'Sepak Bola', 'Paskibra']) => 'Lapangan Olahraga Sekolah',
            in_array($nama, ['Bulu Tangkis', 'Tenis Meja', 'Karate', 'Taekwondo', 'Pencak Silat']) => 'GOR / Aula Sekolah',
            in_array($nama, ['Band']) => 'Ruang Seni & Budaya',
            default => 'Ruang Kegiatan Sekolah',
        };
    }
}
