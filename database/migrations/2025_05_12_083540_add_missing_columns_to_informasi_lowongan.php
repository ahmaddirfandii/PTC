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
            // Tambahkan kolom-kolom yang masih kurang
            if (!Schema::hasColumn('informasi_lowongan', 'perusahaan')) {
                $table->string('perusahaan')->after('jenis_lowongan')->comment('Nama perusahaan/instansi yang membuka lowongan');
            }
            
            if (!Schema::hasColumn('informasi_lowongan', 'lokasi')) {
                $table->string('lokasi')->after('perusahaan')->comment('Lokasi penempatan kerja');
            }
            
            if (!Schema::hasColumn('informasi_lowongan', 'gaji')) {
                $table->string('gaji')->nullable()->after('posisi')->comment('Informasi gaji yang ditawarkan');
            }
            
            if (!Schema::hasColumn('informasi_lowongan', 'kualifikasi')) {
                $table->text('kualifikasi')->after('gaji')->comment('Kualifikasi/persyaratan pelamar');
            }
            
            if (!Schema::hasColumn('informasi_lowongan', 'jenis_pekerjaan')) {
                $table->enum('jenis_pekerjaan', ['penuh_waktu', 'paruh_waktu', 'magang', 'kontrak', 'freelance'])
                    ->default('penuh_waktu')
                    ->after('kualifikasi')
                    ->comment('Jenis pekerjaan yang ditawarkan');
            }
            
            if (!Schema::hasColumn('informasi_lowongan', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->nullable()->after('id')->comment('ID admin yang membuat lowongan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('informasi_lowongan', function (Blueprint $table) {
            // Hapus kolom-kolom tambahan jika perlu rollback
            $columns = [
                'perusahaan',
                'lokasi',
                'gaji',
                'kualifikasi',
                'jenis_pekerjaan',
                'admin_id'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('informasi_lowongan', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
