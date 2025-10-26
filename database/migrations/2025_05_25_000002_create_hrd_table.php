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
        Schema::create('hrd', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nib', 13)->unique()->comment('Nomor Induk Berusaha');
            $table->string('nama_perusahaan');
            $table->string('no_kontak_hrd', 15);
            $table->text('alamat_domisili');
            $table->enum('bidang_usaha', [
                'Pertanian, Kehutanan dan Perikanan',
                'Pertambangan dan Penggalian',
                'Industri Pengolahan',
                'Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin',
                'Treatment Air, Treatment Air Limbah, Treatment dan Pemulihan Material Sampah, dan Aktivitas Remediasi',
                'Konstruksi',
                'Perdagangan Besar dan Eceran; Reparasi dan Perawatan Mobil dan Sepeda Motor',
                'Transportasi dan Pergudangan',
                'Penyediaan Akomodasi dan Penyediaan Makan Minum',
                'Informasi dan Komunikasi',
                'Aktivitas Keuangan dan Asuransi',
                'Real Estat',
                'Aktivitas Profesional, Ilmiah dan Teknis',
                'Aktivitas Penyewaan dan Sewa Guna Usaha tanpa Hak Opsi, Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya',
                'Administrasi Pemerintahan, Pertahanan dan Jaminan Sosial Wajib',
                'Pendidikan',
                'Aktivitas Kesehatan Manusia dan Aktivitas Sosial',
                'Kesenian, Hiburan dan Rekreasi',
                'Aktivitas Jasa Lainnya',
                'Aktivitas Rumah Tangga sebagai Pemberi Kerja',
                'Aktivitas Badan Internasional dan Badan Ekstra Internasional Lainnya'
            ]);
            $table->enum('bentuk_badan_usaha', [
                'PT',
                'CV',
                'Koperasi',
                'UMKM',
                'Yayasan',
                'BUMN',
                'Usaha Dagang',
                'Firma'
            ]);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hrd');
    }
};
