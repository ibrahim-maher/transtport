<?php
// ===========================================
// app/Modules/Driver/routes.php
// ===========================================

use Illuminate\Support\Facades\Route;
use App\Modules\Driver\Controllers\DriverController;

// Admin routes for driver management (protected by firebase.auth and admin middleware)
Route::middleware(['auth.firebase'])->group(function () {
   Route::get('/driver/firebase-debug', [DriverController::class, 'debugFirebase'])->name('driver.debug-firebase');

    // Driver CRUD routes
    Route::get('/drivers', [DriverController::class, 'index'])->name('driver.index');
    Route::get('/drivers/create', [DriverController::class, 'create'])->name('driver.create');
    Route::post('/drivers', [DriverController::class, 'store'])->name('driver.store');
    Route::get('/drivers/{firebaseUid}', [DriverController::class, 'show'])->name('driver.show');
    Route::get('/drivers/{firebaseUid}/edit', [DriverController::class, 'edit'])->name('driver.edit');
    Route::put('/drivers/{firebaseUid}', [DriverController::class, 'update'])->name('driver.update');
    Route::delete('/drivers/{firebaseUid}', [DriverController::class, 'destroy'])->name('driver.destroy');
    
    // Driver status management
    Route::post('/drivers/{firebaseUid}/toggle-status', [DriverController::class, 'toggleStatus'])->name('driver.toggle-status');
    
    // Driver bulk operations
    Route::post('/drivers/sync-firebase', [DriverController::class, 'syncFirebaseDrivers'])->name('driver.sync-firebase');
    Route::post('/drivers/bulk-action', [DriverController::class, 'bulkAction'])->name('driver.bulk-action');
    Route::get('/drivers/export', [DriverController::class, 'export'])->name('driver.export');
    
    // API endpoints for AJAX requests
    Route::prefix('api')->group(function () {
        Route::get('/drivers/{firebaseUid}', [DriverController::class, 'apiShow'])->name('api.driver.show');
        Route::get('/drivers/search', [DriverController::class, 'apiSearch'])->name('api.driver.search');
    });

     // Toggle driver status (activate, deactivate, suspend, verify, reject)
    Route::post('/drivers/{firebaseUid}/toggle-status', [DriverController::class, 'toggleDriverStatus'])
        ->name('driver.toggle-status');
    
    // Sync Firebase drivers
    Route::post('/drivers/sync-firebase', [DriverController::class, 'syncFirebaseDrivers'])
        ->name('driver.sync-firebase');
    
    // Bulk actions
    Route::post('/drivers/bulk-action', [DriverController::class, 'bulkAction'])
        ->name('driver.bulk-action');
    
    // Export drivers
    Route::post('/drivers/export', [DriverController::class, 'export'])
        ->name('driver.export');
    
    // Debug Firebase (optional, for testing)
    Route::get('/drivers/debug-firebase', [DriverController::class, 'debugFirebase'])
        ->name('driver.debug-firebase');
    
    // API endpoints (if needed)
    Route::prefix('api')->group(function () {
        Route::get('/drivers/{firebaseUid}', [DriverController::class, 'apiShow'])
            ->name('driver.api.show');
        
        Route::get('/drivers/search', [DriverController::class, 'apiSearch'])
            ->name('driver.api.search');
        
        Route::post('/drivers/{firebaseUid}/location', [DriverController::class, 'updateLocation'])
            ->name('driver.api.update-location');
        
        Route::post('/drivers/{firebaseUid}/availability', [DriverController::class, 'toggleAvailability'])
            ->name('driver.api.toggle-availability');
        
        Route::get('/drivers/{firebaseUid}/stats', [DriverController::class, 'getStats'])
            ->name('driver.api.stats');
    });
});