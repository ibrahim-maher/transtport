<?php
// app/Modules/Auth/routes.php - UPDATED WITHOUT DASHBOARD

use Illuminate\Support\Facades\Route;
use App\Modules\Auth\Controllers\AuthController;
use App\Modules\Auth\Controllers\ProfileController;

// Public routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Test route
Route::get('test-firebase', [AuthController::class, 'testFirebase'])->name('test-firebase');

// Protected routes
Route::middleware(['auth.firebase'])->group(function () {
    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Redirect root to admin dashboard if authenticated, otherwise to login
Route::get('/', function () {
    if (session()->has('firebase_user')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
})->name('home');