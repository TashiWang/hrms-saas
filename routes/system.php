<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Setting\ModuleController;
use App\Http\Controllers\Setting\RoleController;
use App\Http\Controllers\Setting\UserController;

Route::prefix('system-setting')->group(function () {
    Route::resource('modules', ModuleController::class)->except('show');
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
});