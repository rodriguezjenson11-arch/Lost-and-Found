<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    // Main feed page
    Route::get('/feed', function () {
        return view('feed');
    })->name('feed');
    
    // Redirect dashboard to feed
    Route::get('/dashboard', function () {
        return redirect()->route('feed');
    })->name('dashboard');
});