<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BukuImageController;
use App\Http\Controllers\BukuPublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// ===== Halaman untuk tamu (belum login) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// ===== Halaman yang wajib login =====
Route::middleware('auth')->group(function () {
    Route::get('/home', fn () => redirect()->route('dashboard'))->name('home');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])->name('notifikasi.baca');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Daftar buku sekarang ditampilkan di dashboard (nama route dipertahankan
    // supaya link lama di view seperti route('buku.index') tidak error)
    Route::get('/buku', fn () => redirect()->route('dashboard', request()->query()))->name('buku.index');
    Route::get('/buku/search', fn () => redirect()->route('dashboard', request()->query()))->name('buku.search');

    // Buku (CRUD)
    Route::get('/buku/create', [BookController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BookController::class, 'store'])->name('buku.store');
    Route::get('/buku/{id}/edit', [BookController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{id}', [BookController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}', [BookController::class, 'destroy'])->name('buku.destroy');

    // Buku (tampilan galeri)
    Route::get('/list-buku', [BukuPublicController::class, 'list'])->name('buku.list');
    Route::get('/detail-buku/{buku:buku_seo}', [BukuPublicController::class, 'detail'])->name('galeri.buku');
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

    // Gambar buku
    Route::post('/buku/{buku}/images', [BukuImageController::class, 'store'])->name('buku.images.store');
    Route::delete('/buku-images/{bukuImage}', [BukuImageController::class, 'destroy'])->name('buku-images.destroy');
});

// ===== Khusus admin =====
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class)->except('show');
});