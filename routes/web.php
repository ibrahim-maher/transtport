<?php

use Illuminate\Support\Facades\Route;

// Root route - redirect based on authentication
Route::get('/', function () {
    if (session()->has('firebase_user')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Catch-all fallback for any undefined routes
Route::fallback(function () {
    if (session()->has('firebase_user')) {
        return redirect()->route('admin.dashboard')->with('warning', 'Page not found, redirected to dashboard');
    }
    return redirect()->route('login')->with('warning', 'Page not found, please login');
});