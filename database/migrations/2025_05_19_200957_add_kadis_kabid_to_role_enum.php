<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add 'kadis' and 'kabid' values to the role enum in the users table
     */
    public function up(): void
    {
        // First, get the current column definition
        $columns = DB::select("SHOW COLUMNS FROM users WHERE Field = 'role'");
        $enumStr = $columns[0]->Type;
        
        // Extract existing enum values: enum('super_admin','admin','user')
        preg_match('/^enum\((.*)\)$/', $enumStr, $matches);
        $values = str_getcsv($matches[1], ',', '\'');
        
        // Add new roles if they don't already exist
        if (!in_array('kadis', $values)) {
            $values[] = 'kadis';
        }
        
        if (!in_array('kabid', $values)) {
            $values[] = 'kabid';
        }
        
        // Reconstruct the ENUM string with new values
        $newEnumStr = "enum('" . implode("','" , $values) . "')";
        
        // Update the column
        DB::statement("ALTER TABLE users MODIFY COLUMN role $newEnumStr");
    }

    /**
     * Reverse the migrations.
     * Restore the original role enum in the users table without 'kadis' and 'kabid'
     */
    public function down(): void
    {
        Schema::table('role_enum', function (Blueprint $table) {
            //
        });
    }
};
