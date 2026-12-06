<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConcertController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ScannerController;
use Illuminate\Support\Facades\Route;

// 1. AREA PEMBELI / PENGUNJUNG (Diblokir jika sedang login sebagai Admin atau Scanner)
Route::middleware('buyer.only')->group(function () {
    Route::get('/', [ConcertController::class, 'index'])->name('home');
    Route::get('/concerts/{slug}', [ConcertController::class, 'show'])->name('concerts.show');

    Route::get('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/payment/{invoice_number}', [OrderController::class, 'payment'])->name('orders.payment');
    Route::post('/payment/{invoice_number}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::get('/e-ticket/{invoice_number}', [OrderController::class, 'eticket'])->name('orders.eticket');

    Route::get('/track-order', [OrderController::class, 'trackForm'])->name('orders.track');
    Route::post('/track-order', [OrderController::class, 'trackSearch'])->name('orders.track.search');
});

// 2. AUTENTIKASI TERPISAH (Organizer vs Scanner)
Route::middleware('guest')->group(function () {
    // Daftar & Login Organizer
    Route::get('/organizer/register', [AuthController::class, 'showOrganizerRegister'])->name('organizer.register');
    Route::post('/organizer/register', [AuthController::class, 'registerOrganizer'])->name('organizer.register.post');
    Route::get('/organizer/login', [AuthController::class, 'showOrganizerLogin'])->name('organizer.login');
    Route::post('/organizer/login', [AuthController::class, 'loginOrganizer'])->name('organizer.login.post');

    // Login Petugas Gate Scanner
    Route::get('/scanner/login', [AuthController::class, 'showScannerLogin'])->name('scanner.login');
    Route::post('/scanner/login', [AuthController::class, 'loginScanner'])->name('scanner.login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// 3. AREA KHUSUS ORGANIZER (role:admin)
Route::prefix('organizer')->name('admin.')->middleware(['auth', 'role:admin', 'concert.owner'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/events', [AdminController::class, 'events'])->name('events');
    Route::post('/events', [AdminController::class, 'storeEvent'])->name('events.store');
    Route::delete('/events/{id}', [AdminController::class, 'destroyEvent'])->name('events.destroy');
    Route::get('/events/{id}/edit', [AdminController::class, 'editEvent'])->name('events.edit');
    Route::put('/events/{id}', [AdminController::class, 'updateEvent'])->name('events.update');

    // Kelola & Buat Akun Petugas Scanner + Tugaskan ke Konser
    Route::get('/scanners', [AdminController::class, 'scanners'])->name('scanners');
    Route::post('/scanners', [AdminController::class, 'storeScannerAccount'])->name('scanners.store');
    Route::post('/events/{id}/scanners', [AdminController::class, 'assignScanner'])->name('events.scanners.add');
    Route::delete('/events/{id}/scanners/{userId}', [AdminController::class, 'removeScanner'])->name('events.scanners.remove');

    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
});

// 4. AREA KHUSUS GATE SCANNER (role:scanner)
Route::prefix('scanner')->name('scanner.')->middleware(['auth', 'role:scanner'])->group(function () {
    Route::get('/', [ScannerController::class, 'index'])->name('index');
    Route::get('/{concert_id}/duty', [ScannerController::class, 'duty'])->name('duty');
    Route::post('/verify', [ScannerController::class, 'verify'])->name('verify');
});
