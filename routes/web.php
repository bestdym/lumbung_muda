<?php

use App\Http\Controllers\Admin\DesaController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\RingkasanController;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\MasukController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'beranda')->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [DaftarController::class, 'pilih'])->name('daftar');
    Route::get('/daftar/{peran}', [DaftarController::class, 'formulir'])
        ->whereIn('peran', ['petani', 'pembeli'])->middleware('pendaftaran.dibuka')->name('daftar.formulir');
    Route::post('/daftar/{peran}', [DaftarController::class, 'simpan'])
        ->whereIn('peran', ['petani', 'pembeli'])->middleware(['pendaftaran.dibuka', 'throttle:10,1'])->name('daftar.simpan');

    Route::get('/masuk', [MasukController::class, 'formulir'])->name('masuk');
    Route::post('/masuk', [MasukController::class, 'simpan'])->middleware('throttle:30,1')->name('masuk.simpan');
});

Route::middleware(['auth', 'auth.session', 'bukan.nonaktif'])->group(function () {
    Route::post('/keluar', [MasukController::class, 'keluar'])->name('keluar');

    Route::get('/profil', [ProfilController::class, 'ubah'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'simpan'])->name('profil.simpan');
    Route::put('/profil/sandi', [ProfilController::class, 'gantiSandi'])->middleware('throttle:10,1')->name('profil.sandi');

    Route::view('/petani', 'petani.ringkasan')->middleware('peran:petani')->name('petani.ringkasan');
    Route::view('/pembeli', 'pembeli.ringkasan')->middleware('peran:pembeli')->name('pembeli.ringkasan');

    Route::prefix('admin')->name('admin.')->middleware('peran:admin')->group(function () {
        Route::get('/', RingkasanController::class)->name('ringkasan');

        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::get('/pengguna/{user}', [PenggunaController::class, 'tampil'])->name('pengguna.tampil');
        Route::post('/pengguna/{user}/status', [PenggunaController::class, 'ubahStatus'])->name('pengguna.status');
        Route::post('/pengguna/{user}/sandi', [PenggunaController::class, 'aturUlangSandi'])->name('pengguna.sandi');

        Route::get('/desa', [DesaController::class, 'index'])->name('desa.index');
        Route::post('/desa', [DesaController::class, 'simpan'])->name('desa.simpan');
        Route::delete('/desa/{desa}', [DesaController::class, 'hapus'])->name('desa.hapus');
    });
});
