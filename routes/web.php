<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DataUserController;
use App\Http\Controllers\DataKendaraanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\SewaController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kendaraan', [HomeController::class, 'semuaKendaraan'])->name('kendaraan.semua');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.post');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

    // Admin Data User
    Route::get('/admin/data-user', [DataUserController::class, 'index'])->name('admin.index');
    Route::get('/admin/data-user/create', [DataUserController::class, 'create'])->name('admin.data_user.create');
    Route::post('/admin/data-user', [DataUserController::class, 'store'])->name('admin.data_user.store');
    Route::get('/admin/data-user/{id}/edit', [DataUserController::class, 'edit'])->name('admin.data_user.edit');
    Route::put('/admin/data-user/update/{user}', [DataUserController::class, 'update'])->name('data_user.update');
    Route::delete('/admin/data-user/{user}', [DataUserController::class, 'destroy']);
    Route::post('/admin/data-user/{user}/generate-temp-password', [DataUserController::class, 'generateTempPassword'])
        ->name('users.generateTempPassword');

    // Admin Data Kendaraan
    Route::get('/admin/data-kendaraan', [DataKendaraanController::class, 'index'])->name('admin.data_kendaraan');
    Route::post('/admin/data-kendaraan', [DataKendaraanController::class, 'store'])->name('admin.data_kendaraan.store');
    Route::put('/admin/data-kendaraan/{id}', [DataKendaraanController::class, 'update'])->name('admin.data_kendaraan.update');
    Route::delete('/admin/data-kendaraan/{id}', [DataKendaraanController::class, 'destroy'])->name('admin.data_kendaraan.destroy');

    // Admin Kategori
    Route::get('/admin/kategori', [KategoriController::class, 'index'])->name('admin.kategori');
    Route::post('/admin/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
    Route::get('/admin/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('admin.kategori.edit');
    Route::put('/admin/kategori/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');

    // Admin Harga
    Route::get('/admin/harga', [HargaController::class, 'index'])->name('admin.harga');
    Route::post('/admin/harga', [HargaController::class, 'store'])->name('admin.harga.store');
    Route::put('/admin/harga/{id}', [HargaController::class, 'update'])->name('admin.harga.update');
    Route::delete('/admin/harga/{id}', [HargaController::class, 'destroy'])->name('admin.harga.destroy');
});

Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/beranda', [HomeController::class, 'beranda'])->name('customer.beranda');

    Route::get('/kendaraan/{id}', [HomeController::class, 'detailKendaraan'])->name('kendaraan.detail');
});
