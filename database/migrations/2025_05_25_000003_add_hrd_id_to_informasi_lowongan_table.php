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
            $table->foreignId('hrd_id')->nullable()->after('user_id')->constrained('hrd')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('informasi_lowongan', function (Blueprint $table) {
            $table->dropForeign(['hrd_id']);
            $table->dropColumn('hrd_id');
        });
    }
};
