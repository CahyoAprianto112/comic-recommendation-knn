<?php
use App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;

Route::get('/', [Controllers\HomeController::class, 'index'])->name('home');
Route::get('/komik/{slug}/recommendations', [Controllers\KomikController::class, 'show'])->name('komik.show');
Route::get('/daftar-komik', Controllers\DaftarKomikController::class)->name('daftar.komik');
Route::get('/tentang-kami', [Controllers\AboutController::class, 'index'])->name('tentang-kami');

Route::get('/trending', function () {
  return redirect()->route('home', ['show_all_trending' => 'true']);
})->name('trending');

// Search route
Route::get('/search', [Controllers\KomikController::class, 'search'])->name('search');


// bookmark routes
Route::middleware('auth')->group(function () {
  // Toggle bookmark (AJAX)
  Route::post('/bookmark/{komik}', [Controllers\BookmarkController::class, 'toggle'])->name('bookmark.toggle');

  // Halaman koleksi
  Route::get('/koleksi-saya', [Controllers\BookmarkController::class, 'index'])->name('bookmarks.index');

  // Routes untuk Bookmark PDF
  Route::prefix('bookmarks')->group(function () {
    Route::get('/pdf/preview', [Controllers\BookmarkPDFController::class, 'previewPDF'])->name('bookmark.pdf.preview');
    Route::get('/pdf/generate', [Controllers\BookmarkPDFController::class, 'generatePDF'])->name('bookmark.pdf.generate');
    Route::get('/pdf/download', [Controllers\BookmarkPDFController::class, 'downloadPDF'])->name('bookmark.pdf.download');
  });
});


// Auth routes
Route::middleware('guest')->group(function () {
  Route::get('/login', [Controllers\Auth\AuthController::class, 'showLogin'])->name('login');
  Route::post('/login', [Controllers\Auth\AuthController::class, 'login']);
  Route::get('/register', [Controllers\Auth\AuthController::class, 'showRegister'])->name('register');
  Route::post('/register', [Controllers\Auth\AuthController::class, 'register']);
});

// Routes untuk Komik PDF
Route::get('/komik/{slug}/pdf/preview', [Controllers\KomikPDFController::class, 'previewPDF'])->name('pdf.preview');
Route::get('/komik/{slug}/pdf/generate', [Controllers\KomikPDFController::class, 'generatePDF'])->name('pdf.generate');
Route::get('/komik/{slug}/pdf/download', [Controllers\KomikPDFController::class, 'downloadPDF'])->name('pdf.download');

// Routes untuk Komik Populer PDF
Route::prefix('populer')->group(function () {
  Route::get('/pdf/download', [Controllers\PopulerPDFController::class, 'downloadPDF'])->name('populer.pdf.download');
});

Route::middleware('auth')->group(function () {
  Route::post('/logout', [Controllers\Auth\AuthController::class, 'logout'])->name('logout');
});