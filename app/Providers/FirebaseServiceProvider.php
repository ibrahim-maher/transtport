<?php
// ===========================================
// app/Providers/FirebaseServiceProvider.php
// ===========================================

namespace App\Providers;

use App\Services\Firebase\FirebaseService;
use Illuminate\Support\ServiceProvider;

class FirebaseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register Firebase service as singleton
        $this->app->singleton(FirebaseService::class, function ($app) {
            return new FirebaseService();
        });

        // Register alias for easier access
        $this->app->alias(FirebaseService::class, 'firebase');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Publish configuration file
        $this->publishes([
            __DIR__.'/../../config/firebase.php' => config_path('firebase.php'),
        ], 'firebase-config');
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            FirebaseService::class,
            'firebase',
        ];
    }
}