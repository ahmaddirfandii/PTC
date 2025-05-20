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
        Schema::table('forgot_password_requests', function (Blueprint $table) {
            $table->string('password_terakhir')->nullable();
            $table->string('reset_by')->nullable();
            $table->timestamp('reset_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forgot_password_requests', function (Blueprint $table) {
            //
        });
    }
};
