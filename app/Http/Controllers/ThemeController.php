<?php
// Step 2: Create Theme Controller
// app/Http/Controllers/ThemeController.php

namespace App\Http\Controllers;

use App\Services\ThemeService;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    protected $themeService;

    public function __construct(ThemeService $themeService)
    {
        $this->themeService = $themeService;
    }

    public function setTheme(Request $request)
    {
        $theme = $request->input('theme');
        $this->themeService->setTheme($theme);
        
        return response()->json([
            'success' => true,
            'theme' => $theme,
            'message' => 'Theme updated successfully'
        ]);
    }

    public function getThemes()
    {
        return response()->json([
            'themes' => $this->themeService->getThemes(),
            'current' => $this->themeService->getCurrentTheme()
        ]);
    }

    public function getThemeCSS(Request $request)
    {
        $theme = $request->input('theme', $this->themeService->getCurrentTheme());
        $css = $this->themeService->generateThemeCSS($theme);
        
        return response($css)->header('Content-Type', 'text/css');
    }
}