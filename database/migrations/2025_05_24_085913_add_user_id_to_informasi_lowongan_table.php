<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('informasi_lowongan', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('admin_id')->comment('ID pengguna AKB yang membuat lowongan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('informasi_lowongan', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
};
