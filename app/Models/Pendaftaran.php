<?php

namespace App\Models;

use App\Models\Concerns\HasKegiatanRelation;
use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan pengajuan dan status keanggotaan siswa di ekstrakurikuler atau seni budaya.
 */
class Pendaftaran extends Model
{
    use HasKegiatanRelation;
    /** Nama tabel di database. */
    protected $table = 'pendaftaran';

    /** Mengizinkan mass-assignment untuk seluruh kolom. */
    protected $guarded = [];

    /** Relasi ke siswa yang mendaftar. */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /** Relasi ke ekstrakurikuler yang didaftar. */
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
    }
}
