<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 40)->unique();
            $table->string('nama');
            $table->foreignId('kategori_id')->constrained('kategori_kegiatan')->restrictOnDelete();
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->string('lokasi')->nullable();
            $table->foreignId('penanggung_jawab_id')->constrained('users')->restrictOnDelete();
            $table->enum('status', ['direncanakan', 'dipublikasikan', 'berlangsung', 'selesai', 'dibatalkan'])
                ->default('direncanakan')->index();
            $table->enum('visibilitas', ['publik', 'internal'])->default('internal');
            $table->timestamps();

            $table->index(['tanggal_mulai', 'tanggal_selesai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};