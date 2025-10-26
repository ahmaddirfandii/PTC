<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add 'hrd' value to the role enum in the users table
     */
    public function up(): void
    {
        // First, get the current column definition
        $columns = DB::select("SHOW COLUMNS FROM users WHERE Field = 'role'");
        $enumStr = $columns[0]->Type;
        
        // Extract existing enum values
        preg_match('/^enum\((.*)\)$/', $enumStr, $matches);
        $values = str_getcsv($matches[1], ',', '\'');
        
        // Add new role if it doesn't already exist
        if (!in_array('hrd', $values)) {
            $values[] = 'hrd';
        }
        
        // Reconstruct the ENUM string with new values
        $newEnumStr = "enum('" . implode("','" , $values) . "')";
        
        // Update the column
        DB::statement("ALTER TABLE users MODIFY COLUMN role $newEnumStr");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Get current enum values
        $columns = DB::select("SHOW COLUMNS FROM users WHERE Field = 'role'");
        $enumStr = $columns[0]->Type;
        
        // Extract existing enum values
        preg_match('/^enum\((.*)\)$/', $enumStr, $matches);
        $values = str_getcsv($matches[1], ',', '\'');
        
        // Remove 'hrd' from values
        $values = array_filter($values, function($value) {
            return $value !== 'hrd';
        });
        
        // Reconstruct the ENUM string
        $newEnumStr = "enum('" . implode("','" , $values) . "')";
        
        // Update the column
        DB::statement("ALTER TABLE users MODIFY COLUMN role $newEnumStr");
    }
};
