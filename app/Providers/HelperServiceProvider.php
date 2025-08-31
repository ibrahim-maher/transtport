<?php
// Step 2: Create app/Providers/HelperServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Helpers\AdminUtils;

class HelperServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register AdminUtils as a singleton
        $this->app->singleton('admin.utils', function () {
            return new AdminUtils();
        });
    }

    public function boot(): void
    {
        // Add custom Blade directives
        Blade::directive('formatNumber', function ($expression) {
            return "<?php echo \\App\\Helpers\\AdminUtils::formatNumber($expression); ?>";
        });
        
        Blade::directive('formatDateTime', function ($expression) {
            return "<?php echo \\App\\Helpers\\AdminUtils::formatDateTime($expression); ?>";
        });
        
        Blade::directive('userAvatar', function ($expression) {
            return "<?php echo \\App\\Helpers\\AdminUtils::getUserAvatar($expression); ?>";
        });
        
        Blade::directive('statusBadge', function ($expression) {
            return "<?php echo \\App\\Helpers\\AdminUtils::getStatusBadgeClass($expression); ?>";
        });
    }
}