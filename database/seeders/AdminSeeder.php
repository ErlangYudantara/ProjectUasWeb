<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguarded(function () {
            // Akun admin hanya dibuat lewat seeder, tidak bisa lewat form daftar.
            // Ganti password lewat ADMIN_PASSWORD di .env sebelum dipakai sungguhan.
            User::updateOrCreate(
                ['email' => 'admin@kantin.test'],
                [
                    'nama'     => 'Admin Kantin',
                    'password' => Hash::make(env('ADMIN_PASSWORD', 'admin12345')),
                    'role'     => 'admin',
                ]
            );
        });
    }
}