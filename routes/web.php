<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;

Route::get('/', function () {
    return redirect()->route('reservations.index');
});

Route::prefix('reservations')->name('reservations.')->group(function () {
    Route::get('/', [ReservationController::class, 'index'])->name('index');
    Route::get('/create', [ReservationController::class, 'create'])->name('create');
    Route::post('/', [ReservationController::class, 'store'])->name('store');
    
    Route::patch('/{reservation}/check-in', [ReservationController::class, 'checkIn'])->name('check-in');
    Route::patch('/{reservation}/check-out', [ReservationController::class, 'checkOut'])->name('check-out');
    
    Route::get('/{reservation}/invoice', [ReservationController::class, 'invoice'])->name('invoice');
});

Route::get('/rooms', [\App\Http\Controllers\RoomController::class, 'index'])->name('rooms.index');
Route::get('/guests', [\App\Http\Controllers\GuestController::class, 'index'])->name('guests.index');
Route::get('/invoices', [\App\Http\Controllers\InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
