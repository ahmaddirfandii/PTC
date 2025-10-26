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
        Schema::create('lamaran_lowongan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('lowongan_id')->constrained('informasi_lowongan')->onDelete('cascade');
            
            // Data Pribadi
            $table->string('nik', 16);
            $table->string('nama_lengkap');
            $table->string('email');
            $table->string('telepon');
            $table->text('alamat');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir');
            
            // Data Pendidikan dan Pekerjaan
            $table->string('pendidikan_terakhir');
            $table->text('pengalaman_kerja')->nullable();
            $table->string('cv_path');
            $table->text('keterangan')->nullable();
            
            // Status dan Tracking
            $table->string('status')->default('applied');
            $table->string('external_url')->nullable();
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            
            $table->timestamps();
            
            // Add composite unique constraint to prevent duplicate applications
            $table->unique(['user_id', 'lowongan_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lamaran_lowongan');
    }
};
