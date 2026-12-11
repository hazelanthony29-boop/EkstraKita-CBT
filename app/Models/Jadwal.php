<?php

namespace App\Models;

use App\Models\Concerns\HasKegiatanRelation;
use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan jadwal latihan mingguan ekstrakurikuler atau seni budaya.
 */
class Jadwal extends Model
{
    use HasKegiatanRelation;
    /** Nama tabel di database. */
    protected $table = 'jadwal';

    /** Mengizinkan mass-assignment untuk seluruh kolom. */
    protected $guarded = [];

    /** Relasi ke ekstrakurikuler pemilik jadwal ini. */
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
    }

    /** Relasi ke ruangan tempat jadwal berlangsung. */
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }
}
