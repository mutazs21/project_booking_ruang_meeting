<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat permissions
        $permissions = [
            // Ruang Meeting
            'ruang.view', 'ruang.create', 'ruang.edit', 'ruang.delete',
            // Booking
            'booking.view', 'booking.create', 'booking.edit', 'booking.delete',
            'booking.approve', 'booking.reject', 'booking.cancel',
            // Pegawai
            'pegawai.view', 'pegawai.create', 'pegawai.edit', 'pegawai.delete',
            // Departemen
            'departemen.view', 'departemen.create', 'departemen.edit', 'departemen.delete',
            // Fasilitas
            'fasilitas.view', 'fasilitas.create', 'fasilitas.edit', 'fasilitas.delete',
            // User
            'user.view', 'user.create', 'user.edit', 'user.delete',
            // Laporan
            'laporan.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Buat role Admin (full access)
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Buat role User (akses terbatas)
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $userRole->givePermissionTo([
            'ruang.view',
            'booking.view',
            'booking.create',
            'booking.cancel',
        ]);
    }
}
