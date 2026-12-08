<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan data kehadiran (absensi) siswa pada jadwal ekstrakurikuler.
 */
class Absensi extends Model
{
    /** Nama tabel di database. */
    protected $table = 'absensi';

    /** Mengizinkan mass-assignment untuk seluruh kolom. */
    protected $guarded = [];

    /** Konversi tipe data kolom tanggal_absen menjadi objek Carbon date. */
    protected $casts = [
        'tanggal_absen' => 'date',
    ];

    /** Relasi ke jadwal latihan yang diabsen. */
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }

    /** Relasi ke pengguna (siswa) pemilik catatan absensi. */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
