<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome'); 
});

Route::middleware(['web', 'auth'])->group(function () {
    
    Route::get('/central-dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    require __DIR__.'/system.php';
});

require __DIR__.'/auth.php';