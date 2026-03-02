<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Landlord\Setting\ModuleController;
use App\Http\Controllers\Landlord\Setting\RoleController;
use App\Http\Controllers\Landlord\Setting\UserController;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('system-setting')->group(function () {
        Route::resource('modules', ModuleController::class)->except('show');
        Route::resource('roles', RoleController::class);
        Route::resource('users', UserController::class);
    });
});

require __DIR__.'/auth.php';
