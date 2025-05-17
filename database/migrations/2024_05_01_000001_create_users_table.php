<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique()->nullable();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('no_telepon', 15);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('domisili_kecamatan');
            $table->string('domisili_kelurahan');
            $table->text('alamat');
            $table->enum('profesi', ['IRT', 'Mahasiswa', 'Siswa', 'Lainnya']);
            $table->enum('kategori_kerja', ['AKB', 'AKTB', 'BAK'])->default('BAK');
            $table->boolean('status_profesi_lain')->default(false);
            $table->string('profesi_lain')->nullable();
            $table->enum('role', ['super_admin', 'admin', 'user'])->default('user');
            $table->enum('bidang', [
                'SEKRETARIAT',
                'BIDANG_PENEMPATAN_DAN_PELATIHAN_KETENAGAKERJAAN',
                'BIDANG_HUBUNGAN_INDUSTRIAL_DAN_JAMINAN_SOSIAL_TENAGA_KERJA',
                'BIDANG_KOPERASI_DAN_USAHA_MIKRO',
                'UPTD_BALAI_LATIHAN_KERJA'
            ])->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};