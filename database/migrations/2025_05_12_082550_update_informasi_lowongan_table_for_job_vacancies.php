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
            // Tambahkan kolom baru yang belum ada dan cek terlebih dahulu
            // Jika belum ada posisi tapi ada nama_perusahaan, tambahkan posisi
            if (!Schema::hasColumn('informasi_lowongan', 'posisi')) {
                $table->string('posisi')->nullable()->comment('Posisi atau jabatan yang ditawarkan');
            }

            // Pastikan kolom batas_pendaftaran ada (dengan nama yang sama persis)
            if (!Schema::hasColumn('informasi_lowongan', 'batas_pendaftaran')) {
                $table->date('batas_pendaftaran')->nullable()->comment('Batas akhir pendaftaran');
            }

            // Pastikan kolom link_pendaftaran ada
            if (!Schema::hasColumn('informasi_lowongan', 'link_pendaftaran')) {
                $table->string('link_pendaftaran')->nullable()->comment('Link untuk melamar pekerjaan');
            }

            // Pastikan kolom kontak ada
            if (!Schema::hasColumn('informasi_lowongan', 'kontak')) {
                $table->string('kontak')->nullable()->comment('Nomor kontak atau narahubung');
            }

            // Pastikan kolom poster ada
            if (!Schema::hasColumn('informasi_lowongan', 'poster')) {
                $table->string('poster')->nullable()->comment('Poster atau flyer lowongan');
            }

            // Pastikan kolom status ada
            if (!Schema::hasColumn('informasi_lowongan', 'status')) {
                $table->enum('status', ['aktif', 'ditutup'])->default('aktif')->comment('Status lowongan aktif atau ditutup');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('informasi_lowongan', function (Blueprint $table) {
            // Hapus kolom baru jika ada
            $columns = [
                'posisi',
                'jenis_pekerjaan',
                'batas_pendaftaran',
                'link_pendaftaran',
                'kontak',
                'poster',
                'status'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('informasi_lowongan', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
