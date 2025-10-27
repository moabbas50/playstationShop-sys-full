<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PlayStationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::middleware('auth')->group(function () {
    Route::get('/', [PlayStationController::class, 'index2'])->middleware(['auth', 'verified'])->name('dashboard');
    Route::get('/dashboard', [PlayStationController::class, 'index2'])->middleware(['auth', 'verified'])->name('dashboard');
    Route::get('/showbooking/{id}', [BookingController::class, 'show'])->middleware(['auth', 'verified'])->name('showbook');
});
Route::middleware('auth', 'admin')->group(function () {

    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->name('registered');
    Route::get('/get_users', [AdminController::class, 'index'])->name('get_users');
    Route::get('/delete_user/{id}', [AdminController::class, 'destroy'])->name('delete_user');

    // booking
    Route::get('/get_booking'||'/admin', [BookingController::class, 'index'])->name('get_booking');

    Route::get('/storeStep1_booking/{psid}', [BookingController::class, 'storeStep1'])->name('storeStep1_booking');
    Route::get('/storeStep2_booking/{psid}', [BookingController::class, 'storeStep2'])->name('storeStep2_booking');
    Route::delete('/destroy_booking/{bookid}', [BookingController::class, 'destroy'])->name('destroy_booking');
    // playstation
    Route::get('/get_devices', [PlayStationController::class, 'index'])->name('get_devices');
    Route::get('/create_devices', [PlayStationController::class, 'create'])->name('create_devices');
    Route::post('/store_devices', [PlayStationController::class, 'store'])->name('store_devices');
    Route::get('/edit_devices{id}', [PlayStationController::class, 'edit'])->name('edit_devices');
    Route::post('/update_devices/{id}', [PlayStationController::class, 'update'])->name('update_devices');
    Route::get('/delete_devices/{id}', [PlayStationController::class, 'destroy'])->name('delete_devices');
});
Route::get('/test-ping', function () {
    $ip = '192.168.1.2';
    return \App\Services\DeviceService::isOnline($ip) ? 'online' : 'offline';
});
require __DIR__ . '/auth.php';
