<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Organizer;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SignInController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/events');
Route::get('/login', SignInController::class)->name('login');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/popular', [EventController::class, 'popular'])->name('events.popular');
Route::get('/events/{event}', [EventController::class, 'show'])->middleware('auth')->name('events.show');

Route::middleware('auth')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/events/{event}/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/{booking}/move', [BookingController::class, 'move'])->name('bookings.move');
    Route::get('/bookings/{booking}/payment', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/bookings/{booking}/payment', [PaymentController::class, 'store'])->name('payments.store');
});

Route::middleware('auth')->prefix('organizer')->name('organizer.')->group(function () {
    Route::get('/events', [Organizer\EventController::class, 'index'])->name('events.index');

    Route::middleware('can:manage,event')->group(function () {
        Route::get('/events/{event}/edit', [Organizer\EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [Organizer\EventController::class, 'update'])->name('events.update');
        Route::get('/events/{event}/attendees', [Organizer\EventController::class, 'attendees'])->name('events.attendees');
        Route::post('/events/{event}/attendees', [Organizer\EventController::class, 'export'])->name('events.export');
    });
});

Route::middleware(['auth', 'can:viewAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/history', [Admin\BookingController::class, 'history'])->name('bookings.history');
    Route::get('/bookings/yesterday', [Admin\BookingController::class, 'yesterday'])->name('bookings.yesterday');
    Route::get('/bookings/notes', [Admin\BookingController::class, 'notes'])->name('bookings.notes');
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
});
