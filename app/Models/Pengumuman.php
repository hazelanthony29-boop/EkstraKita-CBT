<?php

namespace App\Models;

use App\Models\Concerns\HasKegiatanRelation;
use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk merepresentasikan pengumuman umum maupun khusus ekstrakurikuler / seni budaya.
 */
class Pengumuman extends Model
{
    use HasKegiatanRelation;

    /** Nama tabel di database. */
    protected $table = 'pengumuman';

    /** Kolom yang diizinkan untuk mass-assignment. */
    protected $fillable = [
        'ekskul_id',
        'senibudaya_id',
        'admin_id',
        'pembina_id',
        'judul',
        'isi',
        'level',
    ];

    /** Relasi ke ekstrakurikuler tujuan pengumuman (null jika pengumuman umum). */
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
    }

    /** Relasi ke admin yang membuat pengumuman (jika dibuat oleh Admin). */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /** Relasi ke pembina yang membuat pengumuman (jika dibuat oleh Pembina). */
    public function pembina()
    {
        return $this->belongsTo(Pembina::class, 'pembina_id');
    }

    /** Mengembalikan pembuat pengumuman (Admin atau Pembina). */
    public function getPembuatAttribute(): Admin|Pembina|null
    {
        return $this->admin ?? $this->pembina;
    }
}
