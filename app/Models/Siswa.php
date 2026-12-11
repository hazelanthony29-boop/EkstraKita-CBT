<?php

namespace App\Models;

use Database\Factories\SiswaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model untuk merepresentasikan akun pengguna dengan peran Siswa.
 */
class Siswa extends Authenticatable
{
    /** @use HasFactory<SiswaFactory> */
    use HasFactory, Notifiable;

    protected $table = 'siswa';

    protected $fillable = [
        'name',
        'email',
        'password',
        'nis',
        'rombel',
        'kelas',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getRoleAttribute(): string
    {
        return 'Siswa';
    }

    public function getNipNisAttribute(): ?string
    {
        return $this->nis;
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'siswa_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }
}
