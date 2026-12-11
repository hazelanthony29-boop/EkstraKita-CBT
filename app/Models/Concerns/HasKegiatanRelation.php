<?php

namespace App\Models\Concerns;

use App\Models\Ekstrakurikuler;
use App\Models\SeniBudaya;

/**
 * Trait bersama untuk model yang dapat merujuk ke Ekstrakurikuler atau SeniBudaya.
 */
trait HasKegiatanRelation
{
    /** Relasi ke seni budaya terkait (jika ada). */
    public function senibudaya()
    {
        return $this->belongsTo(SeniBudaya::class, 'senibudaya_id');
    }

    /** Mengembalikan instance model kegiatan aktif (Ekstrakurikuler atau SeniBudaya). */
    public function getKegiatanAttribute(): Ekstrakurikuler|SeniBudaya|null
    {
        return $this->ekstrakurikuler ?? $this->senibudaya;
    }

    /** Mengembalikan nama kegiatan tanpa membedakan tabel asal. */
    public function getKegiatanNamaAttribute(): ?string
    {
        if ($this->ekstrakurikuler) {
            return $this->ekstrakurikuler->nama_ekskul;
        }

        if ($this->senibudaya) {
            return $this->senibudaya->nama_senibudaya;
        }

        return null;
    }

    /** Mengembalikan label kategori tampilan berdasarkan tabel asal. */
    public function getKegiatanKategoriAttribute(): ?string
    {
        if ($this->ekskul_id) {
            return 'Ekstrakurikuler';
        }

        if ($this->senibudaya_id) {
            return 'Seni & Budaya';
        }

        return null;
    }

    /** Mengembalikan key unik gabungan tipe dan ID kegiatan (misal: "ekskul:4" atau "senibudaya:2"). */
    public function getKegiatanKeyAttribute(): ?string
    {
        if ($this->ekskul_id) {
            return 'ekskul:' . $this->ekskul_id;
        }

        if ($this->senibudaya_id) {
            return 'senibudaya:' . $this->senibudaya_id;
        }

        return null;
    }
}
