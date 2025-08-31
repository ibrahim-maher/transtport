<?php
// Update the routes to include new API endpoints
// app/Modules/Admin/routes.php - UPDATED VERSION

use Illuminate\Support\Facades\Route;
use App\Modules\Admin\Controllers\AdminController;
use App\Modules\Admin\Controllers\UserController;

// All admin routes require authentication
Route::middleware(['auth.firebase'])->group(function () {
    
    // Main admin dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard.alt');
    
    // User management routes
    Route::get('users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('users/{firebaseUid}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::patch('users/{firebaseUid}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
    Route::post('users/sync-firebase', [UserController::class, 'syncFirebaseUsers'])->name('admin.users.sync');
    
    // System information
    Route::get('system-info', [AdminController::class, 'systemInfo'])->name('admin.system-info');
    
    // API routes for AJAX calls
    Route::prefix('api')->group(function () {
        Route::get('firebase-status', [AdminController::class, 'checkFirebaseStatus'])->name('admin.api.firebase-status');
        Route::get('dashboard-stats', [AdminController::class, 'getDashboardStats'])->name('admin.api.dashboard-stats');
        Route::get('real-time-data', [AdminController::class, 'getRealTimeData'])->name('admin.api.real-time-data');
        Route::get('users/{firebaseUid}', [UserController::class, 'show'])->name('admin.api.users.show');
        
        // Testing/Debug endpoints (only available in debug mode)
        Route::post('simulate-data', [AdminController::class, 'simulateDataChange'])->name('admin.api.simulate-data');
    });

    Route::post('theme/set', [App\Http\Controllers\ThemeController::class, 'setTheme'])->name('admin.theme.set');
Route::get('theme/css', [App\Http\Controllers\ThemeController::class, 'getThemeCSS'])->name('admin.theme.css');
Route::get('themes', [App\Http\Controllers\ThemeController::class, 'getThemes'])->name('admin.themes');

});