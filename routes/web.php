<?php

use App\Http\Controllers\JemaatController;
use App\Http\Controllers\Keuangan\TransaksiController;
use App\Http\Controllers\Kegiatan\KegiatanController;
use App\Http\Controllers\Laporan\LaporanController;
use App\Http\Controllers\Arsip\ArsipController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.reset.store');
});

Route::middleware(['auth', 'account.ready'])->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::middleware('can:users.manage')->prefix('pengguna')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/tambah', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}/ubah', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
    Route::post('/{user}/reset-link', [UserController::class, 'resetLink'])->name('reset-link');
    });

    Route::prefix('jemaat')->name('jemaat.')->group(function () {
    Route::get('/', [JemaatController::class, 'index'])->name('index');
    Route::get('/ekspor', [JemaatController::class, 'export'])->name('export');
    Route::get('/tambah', [JemaatController::class, 'create'])->name('create');
    Route::post('/', [JemaatController::class, 'store'])->name('store');
    Route::get('/{jemaat}', [JemaatController::class, 'show'])->name('show');
    Route::get('/{jemaat}/foto', [JemaatController::class, 'foto'])->name('foto');
    Route::get('/{jemaat}/ubah', [JemaatController::class, 'edit'])->name('edit');
    Route::put('/{jemaat}', [JemaatController::class, 'update'])->name('update');
    Route::delete('/{jemaat}', [JemaatController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/pulihkan', [JemaatController::class, 'restore'])->name('restore');
    });

    Route::prefix('keuangan')->name('keuangan.')->group(function () {
    Route::get('/', [TransaksiController::class, 'index'])->name('index');
    Route::get('/tambah', [TransaksiController::class, 'create'])->name('create');
    Route::post('/', [TransaksiController::class, 'store'])->name('store');
    Route::get('/{transaksi}', [TransaksiController::class, 'show'])->name('show');
    Route::get('/{transaksi}/ubah', [TransaksiController::class, 'edit'])->name('edit');
    Route::put('/{transaksi}', [TransaksiController::class, 'update'])->name('update');
    Route::post('/{transaksi}/ajukan', [TransaksiController::class, 'submit'])->name('submit');
    Route::post('/{transaksi}/setujui', [TransaksiController::class, 'approve'])->name('approve');
    Route::post('/{transaksi}/tolak', [TransaksiController::class, 'reject'])->name('reject');
    Route::post('/{transaksi}/batalkan', [TransaksiController::class, 'cancel'])->name('cancel');
    });
    Route::get('/bukti-transaksi/{bukti}', [TransaksiController::class, 'bukti'])->name('bukti-transaksi.show');

    Route::prefix('kegiatan')->name('kegiatan.')->group(function () {
    Route::get('/', [KegiatanController::class, 'index'])->name('index');
    Route::get('/kalender-data', [KegiatanController::class, 'kalenderData'])->name('kalender-data');
    Route::get('/tambah', [KegiatanController::class, 'create'])->name('create');
    Route::post('/', [KegiatanController::class, 'store'])->name('store');
    Route::get('/{kegiatan}', [KegiatanController::class, 'show'])->name('show');
    Route::get('/{kegiatan}/ubah', [KegiatanController::class, 'edit'])->name('edit');
    Route::put('/{kegiatan}', [KegiatanController::class, 'update'])->name('update');
    Route::post('/{kegiatan}/status/{aksi}', [KegiatanController::class, 'ubahStatus'])->name('status');
    Route::post('/{kegiatan}/dokumentasi', [KegiatanController::class, 'uploadDokumentasi'])->name('dokumentasi.store');
    });
    Route::get('/dokumentasi-kegiatan/{dokumentasi}', [KegiatanController::class, 'dokumentasi'])->name('kegiatan-dokumentasi.show');

    Route::prefix('arsip')->name('arsip.')->group(function () {
    Route::get('/', [ArsipController::class, 'index'])->name('index');
    Route::get('/tambah', [ArsipController::class, 'create'])->name('create');
    Route::post('/', [ArsipController::class, 'store'])->name('store');
    Route::get('/{arsip}', [ArsipController::class, 'show'])->name('show');
    Route::get('/{arsip}/berkas', [ArsipController::class, 'file'])->name('file');
    Route::get('/{arsip}/ubah', [ArsipController::class, 'edit'])->name('edit');
    Route::put('/{arsip}', [ArsipController::class, 'update'])->name('update');
    Route::delete('/{arsip}', [ArsipController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/pulihkan', [ArsipController::class, 'restore'])->name('restore');
    Route::delete('/{id}/hapus-permanen', [ArsipController::class, 'forceDelete'])->name('force-delete');
    });

    Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::get('/{jenis}', [LaporanController::class, 'show'])->name('show');
    Route::get('/{jenis}/pdf', [LaporanController::class, 'pdf'])->name('pdf');
    Route::get('/{jenis}/excel', [LaporanController::class, 'excel'])->name('excel');
    });
});