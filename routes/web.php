<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\MasterController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect(auth()->user()?->home() ?? '/login'))->name('home');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::view('/register', 'register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

use App\Http\Controllers\ApplicationController;

Route::middleware(['auth', EnsureRole::class.':client'])->group(function () {
    Route::get('/applications', [ApplicationController::class, 'index']);
    Route::get('/applications/create', [ApplicationController::class, 'create']);
    Route::post('/applications', [ApplicationController::class, 'store']);
});

use App\Http\Controllers\ReviewController;

Route::post('/applications/{application}/review', [ReviewController::class, 'store'])->middleware(['auth', EnsureRole::class.':client']);
use App\Http\Controllers\MasterPanelController;

Route::prefix('master')->middleware(['auth', EnsureRole::class.':master'])->group(function () {
    Route::get('/applications', [MasterPanelController::class, 'index']);
    Route::patch('/applications/{application}/start', [MasterPanelController::class, 'start']);
    Route::patch('/applications/{application}/complete', [MasterPanelController::class, 'complete']);
});
use App\Http\Controllers\AdminPanelController;

Route::prefix('admin')->middleware(['auth', EnsureRole::class.':admin'])->group(function () {
    Route::get('/applications', [AdminPanelController::class, 'index']);
    Route::patch('/applications/{application}/assign', [AdminPanelController::class, 'assign']);
    Route::patch('/applications/{application}/status', [AdminPanelController::class, 'status']);
    Route::get('/masters', [MasterController::class, 'index']);
    Route::get('/masters/create', [MasterController::class, 'create']);
    Route::post('/masters', [MasterController::class, 'store']);
    Route::patch('/masters/{master}/toggle', [MasterController::class, 'toggle']);
    Route::patch('/masters/{master}/services', [MasterController::class, 'sync']);
    Route::get('/catalog', [CatalogController::class, 'index']);
    Route::post('/catalog/{type}/{id?}', [CatalogController::class, 'save']);
    Route::delete('/catalog/{type}/{id}', [CatalogController::class, 'delete']);
});
