<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\ThemeService;

class ThemeMiddleware
{
    protected $themeService;

    public function __construct(ThemeService $themeService)
    {
        $this->themeService = $themeService;
    }

    public function handle(Request $request, Closure $next)
    {
        // Make theme service available in views
        view()->share('themeService', $this->themeService);
        view()->share('currentTheme', $this->themeService->getCurrentTheme());
        
        return $next($request);
    }
}