<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jemaat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('nomor_anggota', 50)->unique();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('email')->nullable();
            $table->date('tanggal_bergabung')->nullable();
            $table->string('status', 20)->default('aktif')->index();
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('nama_lengkap');
            $table->index('tanggal_bergabung');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jemaat');
    }
};