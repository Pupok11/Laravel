<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReviewController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::redirect('/home', '/');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::view('/admin/login', 'login', ['admin' => true])->name('admin.login');
    Route::post('/login', [LoginController::class, 'authenticate'])->middleware('throttle:10,1')->name('login.authenticate');
    Route::view('/register', 'register')->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/booking', [BookingController::class, 'create'])->name('booking');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->name('review.store');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware(AdminMiddleware::class)->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin');
        Route::patch('/admin/{booking}', [AdminController::class, 'update'])->name('admin.update');
    });
});
