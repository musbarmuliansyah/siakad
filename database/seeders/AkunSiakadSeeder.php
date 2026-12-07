<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunSiakadSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dosen
        User::updateOrCreate(
            ['email' => 'dosen@kampus.ac.id'],
            [
                'name' => 'Dr. Samsul, M.Kom',
                'password' => Hash::make('password123'),
                'role' => 'dosen',
            ]
        );

        // 2. Akun Mahasiswa
        $mhsUser = User::updateOrCreate(
            ['email' => 'musbar@kampus.ac.id'],
            [
                'name' => 'Musbar',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
            ]
        );

        Mahasiswa::updateOrCreate(
            ['user_id' => $mhsUser->id],
            [
                'nim' => '220101001',
                'nik_encrypted' => '1271012345678901',
                'ipk' => 3.75,
            ]
        );
    }
}