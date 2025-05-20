<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('forgot_password_requests', function (Blueprint $table) {
            $table->string('ktp_file')->nullable()->after('nomor_telepon');
        });
    }
    
    public function down()
    {
        Schema::table('forgot_password_requests', function (Blueprint $table) {
            $table->dropColumn('ktp_file');
        });
    }
};
