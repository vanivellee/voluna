<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/kegiatan', [HomeController::class, 'index'])->name('activities.index');
Route::get('/kegiatan/{activity}', [HomeController::class, 'show'])->name('activities.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('admin.activities.index');
    })->name('dashboard');

    Route::resource('activities', ActivityController::class)->except(['show']);
});
