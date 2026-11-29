<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConcertController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ScannerController;
use Illuminate\Support\Facades\Route;

// 1. Publik & Guest Checkout
Route::get('/', [ConcertController::class, 'index'])->name('home');
Route::get('/concerts/{slug}', [ConcertController::class, 'show'])->name('concerts.show');

Route::get('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/payment/{invoice_number}', [OrderController::class, 'payment'])->name('orders.payment');
Route::post('/payment/{invoice_number}/pay', [OrderController::class, 'pay'])->name('orders.pay');
Route::get('/e-ticket/{invoice_number}', [OrderController::class, 'eticket'])->name('orders.eticket');

Route::get('/track-order', [OrderController::class, 'trackForm'])->name('orders.track');
Route::post('/track-order', [OrderController::class, 'trackSearch'])->name('orders.track.search');

// 2. Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// 3. Semua Fitur User Login (Tiket Saya & Organizer Hub + Gate Scanner)
Route::middleware('auth')->group(function () {
    Route::get('/my-tickets', [OrderController::class, 'myTickets'])->name('tickets.index');

    Route::prefix('organizer')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/events', [AdminController::class, 'events'])->name('events');
        Route::post('/events', [AdminController::class, 'storeEvent'])->name('events.store');
        Route::post('/events/{id}/scanners', [AdminController::class, 'assignScanner'])->name('events.scanners.add');
        Route::delete('/events/{id}/scanners/{userId}', [AdminController::class, 'removeScanner'])->name('events.scanners.remove');
        Route::delete('/events/{id}', [AdminController::class, 'destroyEvent'])->name('events.destroy');
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');

        // Gate Scanner di dalam menu Organizer
        Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner');
        Route::get('/scanner/{concert_id}/duty', [ScannerController::class, 'duty'])->name('scanner.duty');
        Route::post('/scanner/verify', [ScannerController::class, 'verify'])->name('scanner.verify');
    });
});
