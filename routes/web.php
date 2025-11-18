<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DataUserController;
use App\Http\Controllers\DataKendaraanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [LoginController::class, 'register'])->name('register');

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
    Route::get('/admin/data-kendaraan', [DataKendaraanController::class, 'index'])->name('admin.data_kendaraan.index');

    // Admin Kategori
    Route::get('/admin/kategori', [KategoriController::class, 'index'])->name('admin.kategori');
    Route::post('/admin/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
    Route::get('/admin/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('admin.kategori.edit');
    Route::put('/admin/kategori/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () {
        return view('customer.home');
    });
});
