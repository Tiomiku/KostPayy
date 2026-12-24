<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Login admin
Route::get('/admin/login', [AdminAuthController::class, 'form'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')->name('admin.login.proses');

// Register admin
Route::get('/admin/register', [AdminAuthController::class, 'registerForm'])->name('admin.register');
Route::post('/admin/register', [AdminAuthController::class, 'register'])
    ->middleware('throttle:5,1')->name('admin.register.proses');

// Halaman yang harus login
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::controller(KamarController::class)->prefix('admin/kamar')->group(function () {
        Route::get('/', 'index')->name('admin.kamar');
        Route::get('/tambah', 'create')->name('admin.kamar.tambah');
        Route::post('/', 'store')->name('admin.kamar.simpan');
        Route::get('/contoh', 'showContoh')->name('admin.kamar.contoh');
        Route::get('/{id}', 'show')->whereNumber('id')->name('admin.kamar.detail');
        Route::get('/{id}/ubah', 'edit')->whereNumber('id')->name('admin.kamar.ubah');
        Route::put('/{id}', 'update')->whereNumber('id')->name('admin.kamar.perbarui');
        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('admin.kamar.hapus');
    });

    Route::controller(PenghuniController::class)->prefix('admin/penghuni')->group(function () {
        Route::get('/', 'index')->name('admin.penghuni');
        Route::get('/qr', 'qr')->name('admin.penghuni.qr');
        Route::post('/qr', 'qrUlang')->name('admin.penghuni.qr.ulang');
        Route::get('/tambah', 'create')->name('admin.penghuni.tambah');
        Route::post('/', 'store')->name('admin.penghuni.simpan');
        Route::get('/{id}/ubah', 'edit')->whereNumber('id')->name('admin.penghuni.ubah');
        Route::put('/{id}', 'update')->whereNumber('id')->name('admin.penghuni.perbarui');
        Route::patch('/{id}/status', 'status')->whereNumber('id')->name('admin.penghuni.status');
        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('admin.penghuni.hapus');
    });

    Route::controller(PenyewaanController::class)->prefix('admin/penyewaan')->group(function () {
        Route::get('/', 'index')->name('admin.penyewaan');
        Route::get('/tambah', 'create')->name('admin.penyewaan.tambah');
        Route::post('/', 'store')->name('admin.penyewaan.simpan');
        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('admin.penyewaan.hapus');
    });

    Route::controller(TagihanController::class)->prefix('admin/tagihan')->group(function () {
        Route::get('/', 'index')->name('admin.tagihan');
        Route::get('/tambah', 'create')->name('admin.tagihan.tambah');
        Route::post('/', 'store')->name('admin.tagihan.simpan');
        Route::patch('/{id}/lunas', 'lunas')->whereNumber('id')->name('admin.tagihan.lunas');
        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('admin.tagihan.hapus');
    });

    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');

    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

// Penghuni (user)
Route::controller(UserController::class)->group(function () {
    Route::get('/daftar/{kode}', 'formDaftar')->name('user.daftar');
    Route::post('/daftar/{kode}', 'daftar')->middleware('throttle:5,1')->name('user.daftar.proses');
    Route::get('/masuk', 'formLogin')->name('user.login');
    Route::post('/masuk', 'login')->middleware('throttle:5,1')->name('user.login.proses');
    Route::get('/penghuni', 'beranda')->name('user.beranda');
    Route::get('/penghuni/kamar/{id}', 'kamar')->whereNumber('id')->name('user.kamar');
    Route::post('/penghuni/kamar/{id}', 'pilih')->whereNumber('id')->name('user.pilih');
    Route::delete('/penghuni/pilihan', 'batal')->name('user.batal');
    Route::post('/keluar', 'logout')->name('user.logout');
});
