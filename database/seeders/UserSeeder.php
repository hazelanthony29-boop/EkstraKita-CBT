<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Pembina;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Admin EkstraKita',
            'email' => 'admin@ekstrakita.com',
            'password' => Hash::make('password'),
            'nip' => 'ADMIN001',
        ]);

        Siswa::create([
            'name' => 'Siswa Example',
            'email' => 'siswa@ekstrakita.com',
            'password' => Hash::make('password'),
            'nis' => '987654321',
            'rombel' => 'PPLG XI-4',
            'kelas' => 'XI',
        ]);

        Siswa::create([
            'name' => 'Alya Putri Ramadhani',
            'email' => 'alya@ekstrakita.com',
            'password' => Hash::make('password'),
            'nis' => '12610000',
            'rombel' => 'DKV X-1',
            'kelas' => 'X',
        ]);

        Siswa::create([
            'name' => 'Bagas Aditya Pratama',
            'email' => 'bagas@ekstrakita.com',
            'password' => Hash::make('password'),
            'nis' => '12610001',
            'rombel' => 'TJKT X-3',
            'kelas' => 'X',
        ]);

        Siswa::create([
            'name' => 'Citra Lestari',
            'email' => 'citra@ekstrakita.com',
            'password' => Hash::make('password'),
            'nis' => '12510989',
            'rombel' => 'KLN XI-2',
            'kelas' => 'XI',
        ]);
    }
}
