<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class KadisKabidSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates sample users for Kadis (Kepala Dinas) and Kabid (Kepala Bidang) roles
     */
    public function run(): void
    {
        // Ensure the roles exist with guard_name
        $kadisRole = Role::firstOrCreate(
            ['name' => 'kadis'],
            ['guard_name' => 'web']
        );
        
        $kabidRole = Role::firstOrCreate(
            ['name' => 'kabid'],
            ['guard_name' => 'web']
        );
        
        // Ensure permissions exist
        $permissions = [
            'view_visualization_dashboard',
            'view_statistics'
        ];
        
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['name' => $permission, 'guard_name' => 'web']
            );
        }
        
        // Sync permissions to roles
        $kadisRole->syncPermissions($permissions);
        $kabidRole->syncPermissions($permissions);
        
        // Create Kepala Dinas (Kadis) user if not exists
        $kadisNIK = '737112010170001'; // 15 karakter
        $kadisEmail = 'kadis@disnaker.parepare.go.id';
        
        if (!User::where('nik', $kadisNIK)->exists() && !User::where('email', $kadisEmail)->exists()) {
            $kadis = User::create([
                'nik' => $kadisNIK,
                'email' => $kadisEmail,
                'name' => 'Kepala Dinas Tenaga Kerja',
                'password' => Hash::make('password'),
                'no_telepon' => '081234567899',
                'tempat_lahir' => 'Parepare',
                'tanggal_lahir' => '1970-01-01',
                'domisili_kecamatan' => 'Soreang',
                'domisili_kelurahan' => 'Kampung Pisang',
                'alamat' => 'Jl. Jenderal Ahmad Yani No. 112',
                'profesi' => 'Lainnya', // Using valid ENUM value
                'kategori_kerja' => 'AKB',
                'status_profesi_lain' => true, // Indicating they have another profession
                'profesi_lain' => 'Kepala Dinas', // Storing actual profession here
                'role' => 'kadis',
                'bidang' => 'SEKRETARIAT' // Using valid ENUM value for bidang
            ]);
            $kadis->assignRole('kadis');
            echo "Created Kadis user\n";
            flush();
        } else {
            // User already exists, assign the role if needed
            $kadis = User::where('nik', $kadisNIK)->orWhere('email', $kadisEmail)->first();
            if ($kadis && !$kadis->hasRole('kadis')) {
                $kadis->assignRole('kadis');
                echo "Assigned 'kadis' role to existing user \n\n";
            } else {
                echo "Kadis user already exists \n";
            }
        }
        
        // Create Kepala Bidang (Kabid) users for different departments
        // Using the exact enum values from the database
        $bidangList = [
            'SEKRETARIAT' => 'Sekretariat',
            'BIDANG_PENEMPATAN_DAN_PELATIHAN_KETENAGAKERJAAN' => 'Penempatan dan Pelatihan Tenaga Kerja',
            'BIDANG_HUBUNGAN_INDUSTRIAL_DAN_JAMINAN_SOSIAL_TENAGA_KERJA' => 'Hubungan Industrial',
            'BIDANG_KOPERASI_DAN_USAHA_MIKRO' => 'Koperasi dan Usaha Mikro',
            'UPTD_BALAI_LATIHAN_KERJA' => 'UPTD Balai Latihan Kerja'
        ];
        
        $counter = 1;
        foreach ($bidangList as $bidangCode => $bidangName) {
            $kabidNIK = '73711201018000' . str_pad($counter, 2, '0', STR_PAD_LEFT); // 16 karakter
            $kabidEmail = 'kabid.' . strtolower(str_replace('_', '', $bidangCode)) . '@disnaker.parepare.go.id';
            
            // Check if user already exists
            if (!User::where('nik', $kabidNIK)->exists() && !User::where('email', $kabidEmail)->exists()) {
                $kabid = User::create([
                    'nik' => $kabidNIK,
                    'email' => $kabidEmail,
                    'name' => 'Kepala Bidang ' . $bidangName,
                    'password' => Hash::make('password'),
                    'no_telepon' => '08123456' . str_pad($counter, 4, '0', STR_PAD_LEFT),
                    'tempat_lahir' => 'Parepare',
                    'tanggal_lahir' => '1980-0' . $counter . '-01',
                    'domisili_kecamatan' => 'Bacukiki',
                    'domisili_kelurahan' => 'Lompoe',
                    'alamat' => 'Jl. Veteran No. ' . (10 + $counter),
                    'profesi' => 'Lainnya', // Using valid ENUM value
                    'kategori_kerja' => 'AKB',
                    'status_profesi_lain' => true, // Indicating they have another profession
                    'profesi_lain' => 'Kepala Bidang ' . $bidangName, // Storing actual profession here
                    'role' => 'kabid',
                    'bidang' => $bidangCode
                ]);
                $kabid->assignRole('kabid');
                echo "Created Kabid user for {$bidangName}\n";
                flush();
            } else {
                // User already exists, assign the role if needed
                $kabid = User::where('nik', $kabidNIK)->orWhere('email', $kabidEmail)->first();
                if ($kabid && !$kabid->hasRole('kabid')) {
                    $kabid->assignRole('kabid');
                    echo "Assigned 'kabid' role to existing user for {$bidangName}\n";
                } else {
                    echo "Kabid user for {$bidangName} already exists\n";
                }
            }
            $counter++;
        }
    }
}
