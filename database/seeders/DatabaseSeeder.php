<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Administrator (Login via /admin/login)
        User::updateOrCreate(
            ['email' => 'admin@kampus.ac.id'],
            [
                'name' => 'Administrator DSTI',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // 2. Akun Dosen (Login via /login)
        User::updateOrCreate(
            ['email' => 'dosen@kampus.ac.id'],
            [
                'name' => 'Dr. Samsul , M.Kom.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
            ]
        );

        // 3. Akun Mahasiswa Contoh (Login via /login)
        $mhsUser = User::updateOrCreate(
            ['email' => 'musbar@kampus.ac.id'],
            [
                'name' => 'Musbar',
                'password' => Hash::make('220101001'),
                'role' => 'mahasiswa',
            ]
        );

        Mahasiswa::updateOrCreate(
            ['nim' => '220101001'],
            [
                'user_id' => $mhsUser->id,
                'jurusan' => 'Teknik Komputer dan Informatika',
                'prodi' => 'D4 Teknologi Rekayasa Perangkat Lunak',
                'semester' => 5,
                'kelas' => 'A',
                'nik_encrypted' => '1271012345678901',
                'ipk' => 3.75,
            ]
        );
    }
}