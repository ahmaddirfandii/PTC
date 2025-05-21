<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add new roles for Kadis (Kepala Dinas) and Kabid (Kepala Bidang)
        $kadisRole = Role::firstOrCreate(
            ['name' => 'kadis'],
            ['guard_name' => 'web']
        );
        
        $kabidRole = Role::firstOrCreate(
            ['name' => 'kabid'],
            ['guard_name' => 'web']
        );
        
        // Add permissions for accessing visualization dashboards and statistics
        $permissions = [
            'view_visualization_dashboard',
            'view_statistics'
        ];
        
        $permissionIds = [];
        foreach ($permissions as $permission) {
            $permissionModel = Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['name' => $permission, 'guard_name' => 'web']
            );
            $permissionIds[] = $permissionModel->id;
        }
        
        // Sync permissions to avoid duplicates
        $kadisRole->syncPermissions($permissions);
        $kabidRole->syncPermissions($permissions);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the roles
        $kadisRole = Role::where('name', 'kadis')->first();
        $kabidRole = Role::where('name', 'kabid')->first();
        
        if ($kadisRole) {
            $kadisRole->delete();
        }
        
        if ($kabidRole) {
            $kabidRole->delete();
        }
        
        // Remove the permission
        $permission = Permission::where('name', 'view_visualization_dashboard')->first();
        if ($permission) {
            $permission->delete();
        }
    }
};
