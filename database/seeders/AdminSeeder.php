<?php

namespace Database\Seeders;

use App\Models\Departemen;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan admin user sudah ada, update role saja
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        // Buat departemen default jika belum ada
        $deptIT = Departemen::firstOrCreate(
            ['kode_dept' => 'IT'],
            ['nama_departemen' => 'Teknologi Informasi']
        );

        // Buat profil pegawai untuk admin
        Pegawai::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'user_id'       => $admin->id,
                'id_departemen' => $deptIT->id_departemen,
                'nama_pegawai'  => 'Administrator',
                'jabatan'       => 'System Administrator',
                'is_active'     => true,
            ]
        );

        // Buat user demo
        $user = User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name'     => 'User Demo',
                'password' => Hash::make('password'),
            ]
        );
        $user->assignRole('user');

        Pegawai::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'user_id'       => $user->id,
                'id_departemen' => $deptIT->id_departemen,
                'nama_pegawai'  => 'User Demo',
                'jabatan'       => 'Staff IT',
                'is_active'     => true,
            ]
        );
    }
}
