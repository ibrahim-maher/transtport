
<?php

use Illuminate\Support\Facades\Route;
use App\Modules\User\Controllers\UserController;

    Route::get('/', [UserController::class, 'index'])->name('user.index');
    Route::get('/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/', [UserController::class, 'store'])->name('user.store');
    Route::get('/{firebaseUid}', [UserController::class, 'show'])->name('user.show');
    Route::get('/{firebaseUid}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/{firebaseUid}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/{firebaseUid}', [UserController::class, 'destroy'])->name('user.destroy');
    
    // Status management
    Route::patch('/{firebaseUid}/toggle-status', [UserController::class, 'toggleStatus'])->name('user.toggle-status');
    
    // Bulk operations
    Route::post('/sync', [UserController::class, 'syncFirebaseUsers'])->name('user.sync');
    Route::post('/bulk-action', [UserController::class, 'bulkAction'])->name('user.bulk-action');
    Route::get('/export', [UserController::class, 'export'])->name('user.export');
    
    // API endpoints
    Route::prefix('api')->name('user.api.')->group(function () {
        Route::get('/search', [UserController::class, 'apiSearch'])->name('search');
        Route::get('/{firebaseUid}', [UserController::class, 'apiShow'])->name('show');
    });