<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\PublicDocumentController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Rate limiter untuk form kontak (5 kali per menit per IP)
RateLimiter::for('contact', function (Request $request) {
    return \Illuminate\Cache\RateLimiting\Limit::perMinute(5)->by($request->ip());
});

// Rate limiter untuk login (10 kali per menit per IP)
RateLimiter::for('login', function (Request $request) {
    return \Illuminate\Cache\RateLimiting\Limit::perMinute(10)->by($request->ip());
});

// ─── Public Routes ────────────────────────────────────────────────────────────
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil/sejarah', [PublicController::class, 'profileSejarah'])->name('profile.sejarah');
Route::get('/profil/struktur-organisasi', [PublicController::class, 'profileStruktur'])->name('profile.struktur');
Route::get('/profil/tugas-fungsi', [PublicController::class, 'profileTugas'])->name('profile.tugas');
Route::get('/layanan', [PublicController::class, 'services'])->name('services');
Route::get('/informasi-publik', [PublicController::class, 'documents'])->name('documents');
Route::get('/dokumen/{document}/lihat', [PublicController::class, 'documentView'])->name('documents.view');
Route::get('/dokumen/{document}/unduh', [PublicController::class, 'documentDownload'])->name('documents.download');
Route::get('/berita', [PublicController::class, 'news'])->name('news');
Route::get('/berita/{article:slug}', [PublicController::class, 'newsDetail'])->name('news.detail');
Route::get('/hubungi-kami', [PublicController::class, 'contact'])->name('contact');
Route::post('/hubungi-kami', [PublicController::class, 'contactStore'])
    ->name('contact.store')
    ->middleware('throttle:contact');

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('services', ServiceController::class)->except('show');
    Route::resource('articles', ArticleController::class)->except('show');
    Route::resource('documents', PublicDocumentController::class)->except('show');
    Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);

    Route::get('profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile/header-image/{key}', [AdminProfileController::class, 'deleteHeaderImage'])->name('profile.header-image.delete');

    Route::post('articles/upload-image', [ArticleController::class, 'uploadImage'])->name('articles.upload-image');

    // User management (admin only)
    Route::resource('users', UserController::class)->except('show')->middleware('role:admin');
});

// ─── Breeze Profile Routes ────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
