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
        if (!Role::where('name', 'kadis')->exists()) {
            Role::create(['name' => 'kadis', 'guard_name' => 'web']);
        }
        
        if (!Role::where('name', 'kabid')->exists()) {
            Role::create(['name' => 'kabid', 'guard_name' => 'web']);
        }
        
        // Add permission for accessing visualization dashboards
        if (!Permission::where('name', 'view_visualization_dashboard')->exists()) {
            Permission::create(['name' => 'view_visualization_dashboard', 'guard_name' => 'web']);
        }
        
        // Assign the new permission to the roles
        $kadisRole = Role::where('name', 'kadis')->first();
        $kabidRole = Role::where('name', 'kabid')->first();
        
        if ($kadisRole) {
            $kadisRole->givePermissionTo('view_visualization_dashboard');
            $kadisRole->givePermissionTo('view_statistics');
        }
        
        if ($kabidRole) {
            $kabidRole->givePermissionTo('view_visualization_dashboard');
            $kabidRole->givePermissionTo('view_statistics');
        }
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
