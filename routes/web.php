<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ReturBarangController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\KartuStokController;

Route::get('/', function () {
   return redirect('/barang');
});

Route::resource('satuan', SatuanController::class);
Route::resource('barang', BarangController::class);
Route::resource('vendor', VendorController::class);
Route::patch('margin/{id}/aktifkan', [MarginPenjualanController::class, 'aktifkan'])->name('margin.aktifkan');
Route::resource('margin', MarginPenjualanController::class);
Route::resource('role', RoleController::class);
Route::resource('user', UserController::class);
Route::resource('pengadaan', PengadaanController::class)->only(['index', 'create', 'store', 'show']);
Route::resource('penerimaan', PenerimaanController::class)->only(['index', 'create', 'store', 'show']);
Route::resource('penjualan', PenjualanController::class)->only(['index', 'create', 'store', 'show']);
Route::resource('retur', ReturBarangController::class)->only(['index', 'create', 'store', 'show']);

Route::get('/kartu-stok', [KartuStokController::class, 'index'])->name('kartu_stok.index');

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('role:1')->group(function () {
    Route::resource('role', RoleController::class);
    Route::resource('user', UserController::class);
    Route::resource('margin', MarginPenjualanController::class);
});

Route::middleware('role:1,3,4,5')->group(function () {
    Route::resource('barang', BarangController::class);
    Route::resource('satuan', SatuanController::class);
});

Route::middleware('role:1,4,5')->group(function () {
    Route::resource('vendor', VendorController::class);
});

Route::middleware('role:1,4,5')->group(function () {
    Route::resource('pengadaan', PengadaanController::class)->only(['index', 'create', 'store', 'show']);
});

Route::middleware('role:1,3,4,5')->group(function () {
    Route::resource('penerimaan', PenerimaanController::class)->only(['index', 'create', 'store', 'show']);
});

Route::middleware('role:1,2,5')->group(function () {
    Route::resource('penjualan', PenjualanController::class)->only(['index', 'create', 'store', 'show']);
});

Route::middleware('role:1,3,5')->group(function () {
    Route::resource('retur', ReturBarangController::class)->only(['index', 'create', 'store', 'show']);
});
