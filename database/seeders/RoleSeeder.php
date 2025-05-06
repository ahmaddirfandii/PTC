<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Create roles
        Role::create(['name' => 'super_admin']);
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'user']);

        // Create permissions
        $permissions = [
            'view_dashboard',
            'manage_users',
            'manage_roles',
            'manage_permissions',
            'manage_berita',
            'manage_lowongan',
            'manage_kuesioner',
            'view_statistics',
            'export_data',
            'view_reports',
            'manage_settings',
            'manage_admins'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create SuperAdmin account (for Filament)
        User::create([
            'nik' => '1234567890123456',
            'email' => 'superadmin@disnaker.parepare.go.id',
            'name' => 'Super Admin Disnaker',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567890',
            'tempat_lahir' => 'Parepare',
            'tanggal_lahir' => '1990-01-01',
            'domisili_kecamatan' => 'Kecamatan Parepare',
            'domisili_kelurahan' => 'Kelurahan Parepare',
            'alamat' => 'Jl. Disnaker Parepare',
            'profesi' => 'IRT',
            'kategori_kerja' => 'UK',
            'status_profesi_lain' => false,
            'role' => 'super_admin',
            'bidang' => null
        ])->assignRole('super_admin');

        // Create Admin account with bidang
        User::create([
            'nik' => '1234567890123457',
            'email' => 'admin@disnaker.parepare.go.id',
            'name' => 'Admin Disnaker',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567891',
            'tempat_lahir' => 'Parepare',
            'tanggal_lahir' => '1990-01-02',
            'domisili_kecamatan' => 'Kecamatan Parepare',
            'domisili_kelurahan' => 'Kelurahan Parepare',
            'alamat' => 'Jl. Disnaker Parepare',
            'profesi' => 'IRT',
            'kategori_kerja' => 'UK',
            'status_profesi_lain' => false,
            'role' => 'admin',
            'bidang' => 'SEKRETARIAT'
        ])->assignRole('admin');

        // Create sample user
        $user = User::create([
            'nik' => '1234567890123458',
            'email' => 'user@example.com',
            'name' => 'John Doe',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567892',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '1995-01-01',
            'domisili_kecamatan' => 'Kecamatan Makassar',
            'domisili_kelurahan' => 'Kelurahan Makassar',
            'alamat' => 'Jl. Contoh',
            'profesi' => 'Mahasiswa',
            'kategori_kerja' => 'AKB',
            'status_profesi_lain' => false,
            'role' => 'user',
            'bidang' => null
        ]);

        // Assign user role
        $user->assignRole('user');

        // Assign permissions to roles
        Role::findByName('super_admin')->givePermissionTo(Permission::all());
        
        $adminRole = Role::findByName('admin');
        $adminRole->givePermissionTo($permissions);
    }
}
