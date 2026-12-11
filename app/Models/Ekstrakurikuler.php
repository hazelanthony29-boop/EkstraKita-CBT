<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan data kegiatan ekstrakurikuler.
 */
class Ekstrakurikuler extends Model
{
    /** Nama tabel di database. */
    protected $table = 'ekstrakurikuler';

    /** Mengizinkan mass-assignment untuk seluruh kolom. */
    protected $guarded = [];

    /** Relasi satu-ke-banyak ke jadwal latihan ekstrakurikuler. */
    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'ekskul_id');
    }

    /** Relasi satu-ke-banyak ke data pendaftaran siswa pada ekskul ini. */
    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'ekskul_id');
    }

    /** Relasi satu-ke-banyak ke pengumuman khusus ekstrakurikuler ini. */
    public function pengumumans()
    {
        return $this->hasMany(Pengumuman::class, 'ekskul_id');
    }

    /** Relasi ke pengguna yang bertindak sebagai pembina ekskul. */
    public function pembina()
    {
        return $this->belongsTo(Pembina::class, 'pembina_id');
    }

    /** Relasi ke ruangan default tempat pelaksanaan ekskul. */
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }
}
