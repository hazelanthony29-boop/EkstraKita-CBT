<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan data kegiatan seni dan budaya.
 */
class SeniBudaya extends Model
{
    /** Nama tabel di database. */
    protected $table = 'senibudaya';

    /** Mengizinkan mass-assignment untuk seluruh kolom. */
    protected $guarded = [];

    /** Relasi satu-ke-banyak ke jadwal latihan seni budaya. */
    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'senibudaya_id');
    }

    /** Relasi satu-ke-banyak ke data pendaftaran siswa pada seni budaya ini. */
    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'senibudaya_id');
    }

    /** Relasi satu-ke-banyak ke pengumuman khusus seni budaya ini. */
    public function pengumumans()
    {
        return $this->hasMany(Pengumuman::class, 'senibudaya_id');
    }

    /** Relasi ke pengguna yang bertindak sebagai pembina seni budaya. */
    public function pembina()
    {
        return $this->belongsTo(Pembina::class, 'pembina_id');
    }

    /** Relasi ke ruangan default tempat pelaksanaan seni budaya. */
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }
}
