<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan jadwal latihan mingguan ekstrakurikuler.
 */
class Jadwal extends Model
{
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
