<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// ===== Frontend publik (tanpa login) =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/koleksi', [HomeController::class, 'koleksi'])->name('koleksi.index');
Route::get('/koleksi/{buku}', [HomeController::class, 'show'])->name('koleksi.show');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

// ===== Login =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// ===== Gambar upload (disajikan lewat PHP, tanpa symlink public/storage) =====
// Contoh: /gambar?f=buku/namafile.png
Route::get('/gambar', function (Request $request) {
    $path = (string) $request->query('f', '');

    abort_if($path === '' || str_contains($path, '..') || ! str_starts_with($path, 'buku/'), 404);

    $disk = Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return response()->file($disk->path($path));
})->name('gambar');

// ===== Backend (wajib login) =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route('buku.index'))->name('dashboard');

    Route::prefix('admin')->group(function () {
        Route::get('buku/export-pdf', [BukuController::class, 'exportPdf'])->name('buku.pdf');
        Route::resource('buku', BukuController::class);
    });
});
