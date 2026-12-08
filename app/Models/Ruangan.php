<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan data ruangan atau lokasi kegiatan sekolah.
 */
class Ruangan extends Model
{
    /** Nama tabel di database. */
    protected $table = 'ruangan';

    /** Mengizinkan mass-assignment untuk seluruh kolom. */
    protected $guarded = [];
}
