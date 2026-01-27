<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\KategoriBukuController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\UserController;
// === TAMBAHAN BARU ===
// Import ProfileController yang baru kita buat
use App\Http\Controllers\Admin\ProfileController;

/*
|--------------------------------------------------------------------------
| PETUGAS CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Petugas\KategoriBukuController as PetugasKategori;
use App\Http\Controllers\PengingatController;
// === TAMBAHAN PROFIL PETUGAS ===
// Import PetugasProfileController
use App\Http\Controllers\Petugas\PetugasProfileController;


/*
|--------------------------------------------------------------------------
| USER CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\User\KategoriBukuController as UserKategori;
// === TAMBAHAN PROFIL USER ===
// Import UserProfileController
use App\Http\Controllers\User\UserProfileController;
// --- Koleksi Pribadi sudah ada di KategoriBukuController, jadi tidak perlu controller baru ---


/*
|--------------------------------------------------------------------------
| LOADING PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('auth.loading'))->name('loading');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| REGISTER (KHUSUS USER)
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisterController::class, 'index'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

/*
|--------------------------------------------------------------------------
| DASHBOARD (SETELAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/admin', fn () => view('admin.home'))
        ->name('admin.home');

    Route::get('/petugas', fn () => view('petugas.home'))
        ->name('petugas.home');

    Route::get('/user', fn () => view('user.home'))
        ->name('user.home');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // === TAMBAHAN BARU ===
    // Route untuk Profil Admin
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // KATEGORI BUKU
    Route::get('/kategori-buku', [KategoriBukuController::class, 'index'])->name('kategori');
    Route::get('/kategori-buku/{id}/detail', [KategoriBukuController::class, 'detail'])->name('kategori.detail');
    Route::post('/kategori-buku', [KategoriBukuController::class, 'store'])->name('kategori.store');
    Route::put('/kategori-buku/{id}', [KategoriBukuController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori-buku/{id}', [KategoriBukuController::class, 'destroy'])->name('kategori.destroy');

    // PETUGAS
    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::put('/petugas/{id}', [PetugasController::class, 'update'])->name('petugas.update');
    Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');

    // USER
    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::put('/user/block/{id}', [UserController::class, 'block'])->name('user.block');
    Route::put('/user/unblock/{id}', [UserController::class, 'unblock'])->name('user.unblock');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});

/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/
Route::prefix('petugas')->name('petugas.')->middleware('auth')->group(function () {

    // === TAMBAHAN PROFIL PETUGAS ===
    // Route untuk Profil Petugas
    Route::get('/profile', [PetugasProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [PetugasProfileController::class, 'update'])->name('profile.update');

    // KATEGORI BUKU
    Route::get('/kategori-buku', [PetugasKategori::class, 'index'])->name('kategori');
    Route::get('/detail-buku/{id}', [PetugasKategori::class, 'detail'])->name('detail-buku');

    // RIWAYAT PEMINJAMAN
    Route::get('/riwayat-peminjaman', [PetugasKategori::class, 'riwayat'])->name('riwayat');

    // PERSETUJUAN PEMINJAMAN
    Route::put('/peminjaman/setujui/{id}', [PetugasKategori::class, 'setujui'])->name('peminjaman.setujui');
    Route::put('/peminjaman/tolak/{id}', [PetugasKategori::class, 'tolak'])->name('peminjaman.tolak');

    // PENGEMBALIAN
    Route::put('/pengembalian/terima/{id}', [PetugasKategori::class, 'terimaPengembalian'])->name('pengembalian.terima');
    Route::put('/pengembalian/tolak/{id}', [PetugasKategori::class, 'tolakPengembalian'])->name('pengembalian.tolak');

    // PENGINGAT
    Route::get('/pengingat/{peminjaman}', [PengingatController::class, 'form'])->name('pengingat');
    Route::post('/pengingat/{peminjaman}', [PengingatController::class, 'kirim'])->name('pengingat.kirim');
});

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::prefix('user')->name('user.')->middleware('auth')->group(function () {

    // === TAMBAHAN PROFIL USER ===
    // Route untuk Profil User
    Route::get('/profile', [UserProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');

    // Menampilkan halaman daftar buku utama
    Route::get('/kategori-buku', [UserKategori::class, 'index'])->name('kategori');

    // Menampilkan halaman detail buku (rating, ulasan, pinjam)
    Route::get('/detail-buku/{id}', [UserKategori::class, 'detail'])->name('detail-buku');

    // Menangani form peminjaman buku
    Route::post('/pinjam/{id}', [UserKategori::class, 'pinjam'])->name('pinjam');

    // Menampilkan halaman riwayat peminjaman pribadi user
    Route::get('/riwayat-peminjaman', [UserKategori::class, 'riwayat'])->name('riwayat');

    // === KOLEKSI PRIBADI YANG SUDAH DIPERBAIKI ===
    // Route untuk halaman koleksi pribadi user, mengarah ke metode di KategoriBukuController
    Route::get('/koleksi-pribadi', [UserKategori::class, 'koleksiPribadi'])->name('koleksi-pribadi');

    // Menangani pengajuan pengembalian dari halaman riwayat
    Route::put('/pengembalian/{id}', [UserKategori::class, 'ajukanPengembalian'])->name('pengembalian');

    // Menyimpan rating buku
    Route::post('/rating/{categoryId}', [UserKategori::class, 'rating'])->name('rating');

    // Menyimpan ulasan buku
    Route::post('/ulasan/{categoryId}', [UserKategori::class, 'ulasan'])->name('ulasan');

    // Menampilkan halaman pengingat untuk user
    Route::get('/pengingat', [PengingatController::class, 'userPengingat'])->name('pengingat');
});