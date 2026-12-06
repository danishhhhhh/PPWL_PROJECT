<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;

Auth::routes([
    'register' => false,
    'reset' => false,
]);

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('rents.index')
        : redirect()->route('login');
});

Route::get('/rents', [RentController::class, 'index'])->name('rents.index');

Route::get('/rents/search', [RentController::class, 'search'])->name('rents.search');

Route::get('/rents/create', [RentController::class, 'create']);
Route::post('/rents', [RentController::class, 'store']);

Route::get('/rents/{id}/edit', [RentController::class, 'edit']);
Route::put('/rents/{id}', [RentController::class, 'update']);

Route::delete('/rents/{id}', [RentController::class, 'destroy']);

Route::get('/list-rent', [RentController::class, 'listrent'])->name('rents.list');
Route::get('/detail-rent/{slug}', [RentController::class, 'galrent'])->name('galeri.rent');

Route::resource('users', UserController::class)->except(['show']);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::resource('gallery', GalleryController::class);

// ===== Login SSO Google (khusus tamu) =====
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// ===== Notifikasi (wajib login) =====
Route::middleware('auth')->group(function () {
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])->name('notifications.markRead');
});
