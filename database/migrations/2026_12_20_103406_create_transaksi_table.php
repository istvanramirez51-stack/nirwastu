<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi', 40)->unique();
            $table->date('tanggal');
            $table->enum('tipe', ['pemasukan', 'pengeluaran']);
            $table->foreignId('kategori_id')->constrained('kategori_transaksi')->restrictOnDelete();
            $table->string('deskripsi');
            $table->unsignedBigInteger('nominal'); // rupiah, bulat
            $table->string('metode_pembayaran', 50);
            $table->enum('status_verifikasi', ['draft', 'menunggu_verifikasi', 'disetujui', 'ditolak', 'dibatalkan'])
                ->default('draft')->index();
            $table->text('alasan_penolakan')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            // Transaksi koreksi/pembatalan menunjuk ke transaksi asal (FR-FIN-007), tidak menghapusnya.
            $table->foreignId('koreksi_dari_id')->nullable()->constrained('transaksi')->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal', 'tipe', 'status_verifikasi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};