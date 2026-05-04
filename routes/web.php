<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\MenuKategoriController;
use App\Http\Controllers\MenuBukuController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\PosController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'view'])->name('login');
Route::post('/authenticate', [LoginController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| GOOGLE LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', [GoogleController::class, 'redirect']);
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

/*
|--------------------------------------------------------------------------
| OTP FLOW (IMPORTANT)
|--------------------------------------------------------------------------
*/
Route::get('/otp', [OtpController::class, 'index'])
    ->middleware('web');

Route::post('/otp', [OtpController::class, 'verify'])
    ->middleware('web');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'view'])->name('home');

    Route::get('/kategori', [MenuKategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create', [MenuKategoriController::class, 'create'])->name('kategori.create');
    Route::post('/kategori/store', [MenuKategoriController::class, 'store'])->name('kategori.store');
    Route::delete('/kategori/{id}', [MenuKategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('/buku', [MenuBukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/create', [MenuBukuController::class, 'create'])->name('buku.create');
    Route::post('/buku/store', [MenuBukuController::class, 'store'])->name('buku.store');
    Route::delete('/buku/{id}', [MenuBukuController::class, 'destroy'])->name('buku.destroy');

    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index')->middleware('auth');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang/store', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])->name('barang.edit');
    Route::post('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
    Route::post('/barang/cetak', [BarangController::class, 'cetak'])->name('barang.cetak');
});

// 🔥 TANPA AUTH (untuk AJAX)
Route::get('/get-provinsi', [WilayahController::class, 'getProvinsi']);
Route::get('/get-kota/{id}', [WilayahController::class, 'getKota']);
Route::get('/get-kecamatan/{id}', [WilayahController::class, 'getKecamatan']);
Route::get('/get-kelurahan/{id}', [WilayahController::class, 'getKelurahan']);

// 🔒 tetap pakai auth untuk halaman
Route::middleware(['auth'])->group(function () {
    Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');
});

Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
Route::get('/barang/{kode}', [PosController::class, 'getBarang']);
Route::post('/pos/simpan', [PosController::class, 'simpan']);

Route::get('/scan', function () {
    return view('scan.index');
});