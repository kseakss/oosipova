<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;

Route::get('/', [SiteController::class, 'index'])->name('home');

// Бронирование
Route::post('/book-ticket', [BookingController::class, 'bookTicket'])->name('book.ticket');
Route::post('/book-rental', [BookingController::class, 'bookRental'])->name('book.rental');

// Оплата
Route::get('/payment/{booking}', [PaymentController::class, 'process'])->name('payment.process');
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/success', [PaymentController::class, 'success'])->name('success');
// Админ-панель
Route::prefix('admin')->name('admin.')->group(function () {
    // Управление коньками
    Route::get('/skates', [App\Http\Controllers\Admin\SkateController::class, 'index'])->name('skates.index');
    Route::get('/skates/create', [App\Http\Controllers\Admin\SkateController::class, 'create'])->name('skates.create');
    Route::post('/skates', [App\Http\Controllers\Admin\SkateController::class, 'store'])->name('skates.store');
    Route::get('/skates/{skate}/edit', [App\Http\Controllers\Admin\SkateController::class, 'edit'])->name('skates.edit');
    Route::put('/skates/{skate}', [App\Http\Controllers\Admin\SkateController::class, 'update'])->name('skates.update');
    Route::delete('/skates/{skate}', [App\Http\Controllers\Admin\SkateController::class, 'destroy'])->name('skates.destroy');
    
    // Просмотр бронирований
    Route::get('/tickets', [App\Http\Controllers\Admin\BookingController::class, 'tickets'])->name('bookings.tickets');
    Route::get('/rentals', [App\Http\Controllers\Admin\BookingController::class, 'rentals'])->name('bookings.rentals');
});