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
        Role::firstOrCreate(['name' => 'super_admin']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);
        Role::firstOrCreate(['name' => 'kadis']);
        Role::firstOrCreate(['name' => 'kabid']);
        Role::firstOrCreate(['name' => 'hrd']);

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
            if (!Permission::where('name', $permission)->where('guard_name', 'web')->exists()) {
                Permission::create([
                    'name' => $permission,
                    'guard_name' => 'web'
                ]);
            }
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
            'kategori_kerja' => 'BAK',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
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
            'kategori_kerja' => 'BAK',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'admin',
            'bidang' => 'SEKRETARIAT'
        ])->assignRole('admin');

        // Create sample user
        // User AKB (Bacukiki)
        $user = User::create([
            'nik' => '1234567890123458',
            'email' => 'user1@example.com',
            'name' => 'John Doe',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567892',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '1995-01-01',
            'domisili_kecamatan' => 'Bacukiki',
            'domisili_kelurahan' => 'Watang Bacukiki',
            'alamat' => 'Jl. AKB',
            'profesi' => 'Mahasiswa',
            'kategori_kerja' => 'AKB',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        // User AKTB (Bacukiki Barat)
        $user = User::create([
            'nik' => '1234567890123459',
            'email' => 'user2@example.com',
            'name' => 'Jane Smith',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567893',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '1994-02-02',
            'domisili_kecamatan' => 'Bacukiki Barat',
            'domisili_kelurahan' => 'Kampung Baru',
            'alamat' => 'Jl. AKTB',
            'profesi' => 'IRT',
            'kategori_kerja' => 'AKTB',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        // User BAK (Soreang)
        $user = User::create([
            'nik' => '1234567890123460',
            'email' => 'user3@example.com',
            'name' => 'Bob Johnson',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567894',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '1993-03-03',
            'domisili_kecamatan' => 'Soreang',
            'domisili_kelurahan' => 'Bukit Indah',
            'alamat' => 'Jl. UK',
            'profesi' => 'Siswa',
            'kategori_kerja' => 'BAK',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        // User AKB Tambahan (Bacukiki)
        $user = User::create([
            'nik' => '1234567890123461',
            'email' => 'user4@example.com',
            'name' => 'Alice Brown',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567895',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '1996-04-04',
            'domisili_kecamatan' => 'Bacukiki',
            'domisili_kelurahan' => 'Galung Maloang',
            'alamat' => 'Jl. AKB 2',
            'profesi' => 'Mahasiswa',
            'kategori_kerja' => 'AKB',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        $user = User::create([
            'nik' => '1234567890123462',
            'email' => 'user5@example.com',
            'name' => 'Charlie Davis',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567896',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '1997-05-05',
            'domisili_kecamatan' => 'Bacukiki',
            'domisili_kelurahan' => 'Lemoe',
            'alamat' => 'Jl. AKB 3',
            'profesi' => 'Mahasiswa',
            'kategori_kerja' => 'AKB',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        // User AKTB Tambahan (Bacukiki Barat)
        $user = User::create([
            'nik' => '1234567890123463',
            'email' => 'user6@example.com',
            'name' => 'Diana Evans',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567897',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '1998-06-06',
            'domisili_kecamatan' => 'Bacukiki Barat',
            'domisili_kelurahan' => 'Cappa Galung',
            'alamat' => 'Jl. AKTB 2',
            'profesi' => 'IRT',
            'kategori_kerja' => 'AKTB',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        $user = User::create([
            'nik' => '1234567890123464',
            'email' => 'user7@example.com',
            'name' => 'Frank Foster',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567898',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '1999-07-07',
            'domisili_kecamatan' => 'Bacukiki Barat',
            'domisili_kelurahan' => 'Lumpue',
            'alamat' => 'Jl. AKTB 3',
            'profesi' => 'IRT',
            'kategori_kerja' => 'AKTB',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        // User BAK Tambahan (Soreang)
        $user = User::create([
            'nik' => '1234567890123465',
            'email' => 'user8@example.com',
            'name' => 'Grace Green',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567899',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '2000-08-08',
            'domisili_kecamatan' => 'Soreang',
            'domisili_kelurahan' => 'Kampung Pisang',
            'alamat' => 'Jl. UK 2',
            'profesi' => 'Siswa',
            'kategori_kerja' => 'BAK',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        $user = User::create([
            'nik' => '1234567890123466',
            'email' => 'user9@example.com',
            'name' => 'Henry Harris',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567900',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '2001-09-09',
            'domisili_kecamatan' => 'Soreang',
            'domisili_kelurahan' => 'Lakessi',
            'alamat' => 'Jl. UK 3',
            'profesi' => 'Siswa',
            'kategori_kerja' => 'BAK',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        // User AKB Tambahan (Ujung)
        $user = User::create([
            'nik' => '1234567890123467',
            'email' => 'user10@example.com',
            'name' => 'Ivy Jackson',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567901',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '2002-10-10',
            'domisili_kecamatan' => 'Ujung',
            'domisili_kelurahan' => 'Labukkang',
            'alamat' => 'Jl. AKB 4',
            'profesi' => 'Mahasiswa',
            'kategori_kerja' => 'AKB',
            'status_profesi_lain' => false,
            'profesi_lain' => null,
            'role' => 'user',
            'bidang' => null
        ]);

        $user = User::create([
            'nik' => '1234567890123468',
            'email' => 'user11@example.com',
            'name' => 'Jack Kim',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567902',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '2003-11-11',
            'domisili_kecamatan' => 'Ujung',
            'profesi_lain' => null,
            'domisili_kelurahan' => 'Lapadde',
            'alamat' => 'Jl. AKB 5',
            'profesi' => 'Mahasiswa',
            'kategori_kerja' => 'AKB',
            'status_profesi_lain' => false,
            'role' => 'user',
            'bidang' => null
        ]);

        // User AKTB Tambahan (Ujung)
        $user = User::create([
            'nik' => '1234567890123469',
            'email' => 'user12@example.com',
            'name' => 'Karen Lee',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567903',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '2004-12-12',
            'domisili_kecamatan' => 'Ujung',
            'domisili_kelurahan' => 'Mallusetasi',
            'alamat' => 'Jl. AKTB 4',
            'profesi' => 'IRT',
            'kategori_kerja' => 'AKTB',
            'status_profesi_lain' => false,
            'role' => 'user',
            'bidang' => null
        ]);

        $user = User::create([
            'nik' => '1234567890123470',
            'email' => 'user13@example.com',
            'name' => 'Liam Miller',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567904',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '2005-01-13',
            'domisili_kecamatan' => 'Ujung',
            'domisili_kelurahan' => 'Ujung Bulu',
            'alamat' => 'Jl. AKTB 5',
            'profesi' => 'IRT',
            'kategori_kerja' => 'AKTB',
            'status_profesi_lain' => false,
            'role' => 'user',
            'bidang' => null
        ]);

        // User BAK Tambahan (Ujung)
        $user = User::create([
            'nik' => '1234567890123471',
            'email' => 'user14@example.com',
            'name' => 'Mia Nelson',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567905',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '2006-02-14',
            'domisili_kecamatan' => 'Ujung',
            'domisili_kelurahan' => 'Ujung Sabbang',
            'alamat' => 'Jl. UK 4',
            'profesi' => 'Siswa',
            'kategori_kerja' => 'BAK',
            'status_profesi_lain' => false,
            'role' => 'user',
            'bidang' => null
        ]);

        $user = User::create([
            'nik' => '1234567890123472',
            'email' => 'user15@example.com',
            'name' => 'Noah Parker',
            'password' => Hash::make('password'),
            'no_telepon' => '081234567906',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '2007-03-15',
            'domisili_kecamatan' => 'Ujung',
            'domisili_kelurahan' => 'Labukkang',
            'alamat' => 'Jl. UK 5',
            'profesi' => 'Siswa',
            'kategori_kerja' => 'BAK',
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
