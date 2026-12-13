<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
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
// Menyajikan gambar upload (tanpa symlink public/storage)
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);

    $disk = Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return response()->file($disk->path($path));
})->where('path', '.*');

// ===== Backend (wajib login) =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route('buku.index'))->name('dashboard');

    Route::prefix('admin')->group(function () {
        Route::get('buku/export-pdf', [BukuController::class, 'exportPdf'])->name('buku.pdf');
        Route::resource('buku', BukuController::class);
    });
});
Route::get('/cek-storage', function () {
    return [
        'base_path' => base_path(),
        'public_disk' => Storage::disk('public')->path(''),
        'files' => Storage::disk('public')->allFiles(),
    ];
});
