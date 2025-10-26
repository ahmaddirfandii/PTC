<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if user_id column exists
        if (Schema::hasColumn('informasi_lowongan', 'user_id')) {
            // Try to drop foreign key constraint if it exists
            try {
                DB::statement('ALTER TABLE informasi_lowongan DROP FOREIGN KEY informasi_lowongan_user_id_foreign');
            } catch (\Exception $e) {
                // Foreign key doesn't exist, that's fine
            }
            
            // Drop the column
            Schema::table('informasi_lowongan', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('informasi_lowongan', function (Blueprint $table) {
            // Re-add user_id column if migration is rolled back
            $table->foreignId('user_id')->nullable()->after('admin_id')->comment('ID pengguna AKB yang membuat lowongan');
        });
    }
};
