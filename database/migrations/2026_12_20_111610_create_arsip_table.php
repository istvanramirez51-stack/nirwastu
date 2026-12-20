<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_arsip', 40)->unique();
            $table->string('nama_dokumen');
            $table->foreignId('kategori_id')->constrained('kategori_arsip')->restrictOnDelete();
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_dokumen')->nullable();
            $table->string('nama_file');
            $table->string('path_file');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('ukuran_file');
            $table->enum('tingkat_akses', ['umum', 'terbatas'])->default('umum');
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('nama_dokumen');
            $table->index('tanggal_dokumen');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip');
    }
};