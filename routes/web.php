<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\Backend\PesananBackendController;

Route::get('/', function () {
    return redirect()->route('backend.login');
});

Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])
    ->name('backend.beranda')->middleware('auth');

Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login');
Route::post('backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

Route::resource('backend/user', UserController::class, ['as' => 'backend'])->middleware('auth');
Route::get('backend/laporan/formuser', [UserController::class, 'formUser'])
    ->name('backend.laporan.formuser')->middleware('auth');
Route::post('backend/laporan/cetakuser', [UserController::class, 'cetakUser'])
    ->name('backend.laporan.cetakuser')->middleware('auth');

Route::resource('backend/kategori', KategoriController::class, ['as' => 'backend'])->middleware('auth');

Route::resource('backend/produk', ProdukController::class, ['as' => 'backend'])->middleware('auth');
Route::post('foto-produk/store', [ProdukController::class, 'storeFoto'])
    ->name('backend.foto_produk.store')->middleware('auth');
Route::delete('foto-produk/{id}', [ProdukController::class, 'destroyFoto'])
    ->name('backend.foto_produk.destroy')->middleware('auth');
Route::get('backend/laporan/formproduk', [ProdukController::class, 'formProduk'])
    ->name('backend.laporan.formproduk')->middleware('auth');
Route::post('backend/laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])
    ->name('backend.laporan.cetakproduk')->middleware('auth');
    
// Route profile
Route::get('backend/profile', [UserController::class, 'profile'])
    ->name('backend.profile')->middleware('auth');

// Route toggle status produk
Route::get('backend/produk/{id}/toggle-status', [ProdukController::class, 'toggleStatus'])
    ->name('backend.produk.toggle')->middleware('auth');

// ===== FRONTEND =====
Route::get('/', [FrontendController::class, 'home'])->name('frontend.home');
Route::get('frontend/produk', [FrontendController::class, 'produk'])->name('frontend.produk');
Route::get('frontend/login', [FrontendController::class, 'loginForm'])->name('frontend.login');
Route::post('frontend/login', [FrontendController::class, 'login'])->name('frontend.login.post');
Route::get('frontend/register', [FrontendController::class, 'registerForm'])->name('frontend.register');
Route::post('frontend/register', [FrontendController::class, 'register'])->name('frontend.register.post');
// ===== KERANJANG (Frontend) =====
Route::middleware(['auth'])->group(function () {
    Route::get('keranjang', [KeranjangController::class, 'index'])->name('frontend.keranjang');
    Route::post('keranjang/tambah', [KeranjangController::class, 'tambah'])->name('frontend.keranjang.tambah');
    Route::post('keranjang/update/{id}', [KeranjangController::class, 'update'])->name('frontend.keranjang.update');
    Route::delete('keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])->name('frontend.keranjang.hapus');

    // ===== PESANAN (Frontend) =====
    Route::get('pesanan', [PesananController::class, 'index'])->name('frontend.pesanan.index');
    Route::get('pesanan/{id}', [PesananController::class, 'show'])->name('frontend.pesanan.show');
    Route::post('pesanan/checkout', [PesananController::class, 'checkout'])->name('frontend.pesanan.checkout');
    Route::post('pesanan/{id}/batalkan', [PesananController::class, 'batalkan'])->name('frontend.pesanan.batalkan');
});

// ===== PESANAN (Backend) =====
Route::get('backend/pesanan', [PesananBackendController::class, 'index'])
    ->name('backend.pesanan.index')->middleware('auth');
Route::get('backend/pesanan/{id}', [PesananBackendController::class, 'show'])
    ->name('backend.pesanan.show')->middleware('auth');
Route::post('backend/pesanan/{id}/status', [PesananBackendController::class, 'updateStatus'])
    ->name('backend.pesanan.status')->middleware('auth');