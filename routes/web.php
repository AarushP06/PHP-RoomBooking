<?php

use App\Http\Controllers\RoomBooking\RequesterController;
use App\Http\Controllers\RoomBooking\RoomBookingController;
use App\Http\Controllers\RoomBooking\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('room-booking')->name('room-booking.')->group(function (): void {
    Route::get('/', [RoomBookingController::class, 'index'])->name('index');

    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
    Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
    Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

    Route::get('/requesters', [RequesterController::class, 'index'])->name('requesters.index');
    Route::get('/requesters/create', [RequesterController::class, 'create'])->name('requesters.create');
    Route::post('/requesters', [RequesterController::class, 'store'])->name('requesters.store');

    Route::get('/bookings', [RoomBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [RoomBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [RoomBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [RoomBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/cancel', [RoomBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::patch('/bookings/{booking}/complete', [RoomBookingController::class, 'complete'])->name('bookings.complete');
});
