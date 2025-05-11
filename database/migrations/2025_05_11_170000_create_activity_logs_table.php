<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('causer_id')->nullable(); // user yang melakukan aksi
            $table->string('causer_role')->nullable(); // role: admin/user/super_admin
            $table->string('event'); // created/updated/deleted
            $table->string('subject_type'); // Model
            $table->unsignedBigInteger('subject_id')->nullable(); // id record
            $table->json('properties')->nullable(); // perubahan detail
            $table->timestamps();
            $table->foreign('causer_id')->references('id')->on('users')->onDelete('set null');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
