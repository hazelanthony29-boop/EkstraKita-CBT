<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan pengajuan dan status keanggotaan siswa di ekstrakurikuler.
 */
class Pendaftaran extends Model
{
    /** Nama tabel di database. */
    protected $table = 'pendaftaran';

    /** Mengizinkan mass-assignment untuk seluruh kolom. */
    protected $guarded = [];

    /** Relasi ke pengguna (siswa) yang mendaftar. */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    /** Relasi ke ekstrakurikuler yang didaftar. */
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
    }
}
