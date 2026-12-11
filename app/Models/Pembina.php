<?php

namespace App\Models;

use Database\Factories\PembinaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model untuk merepresentasikan akun pengguna dengan peran Pembina.
 */
class Pembina extends Authenticatable
{
    /** @use HasFactory<PembinaFactory> */
    use HasFactory, Notifiable;

    protected $table = 'pembina';

    protected $fillable = [
        'name',
        'email',
        'password',
        'nip',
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
        return 'Pembina';
    }

    public function getNipNisAttribute(): ?string
    {
        return $this->nip;
    }

    public function ekstrakurikulers()
    {
        return $this->hasMany(Ekstrakurikuler::class, 'pembina_id');
    }

    public function senibudayas()
    {
        return $this->hasMany(SeniBudaya::class, 'pembina_id');
    }

    public function pengumumans()
    {
        return $this->hasMany(Pengumuman::class, 'pembina_id');
    }
}
