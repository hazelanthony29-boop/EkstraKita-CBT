<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan pengumuman umum maupun khusus ekstrakurikuler.
 */
class Pengumuman extends Model
{
    /** Nama tabel di database. */
    protected $table = 'pengumuman';

    /** Kolom yang diizinkan untuk mass-assignment. */
    protected $fillable = [
        'ekskul_id',
        'user_id',
        'judul',
        'isi',
        'level',
    ];

    /** Relasi ke ekstrakurikuler tujuan pengumuman (null jika pengumuman umum). */
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
    }

    /** Relasi ke pengguna (Admin/Pembina) yang membuat pengumuman. */
    public function pembuat()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
