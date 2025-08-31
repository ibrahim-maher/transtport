<?php
// Step 1: Create Theme Service
// app/Services/ThemeService.php

namespace App\Services;

use Illuminate\Support\Facades\Cookie;

class ThemeService
{
    private array $themes = [
        'default' => [
            'name' => 'Default Blue',
            'primary' => '#1e3a8a',
            'secondary' => '#3b82f6',
            'accent' => '#ff6b35',
            'success' => '#10b981',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
            'dark' => '#1f2937',
            'light' => '#f8fafc',
            'background' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'sidebar_gradient' => 'linear-gradient(180deg, #1e3a8a 0%, #1f2937 100%)',
            'card_background' => 'rgba(255, 255, 255, 0.95)',
            'text_primary' => '#1f2937',
            'text_secondary' => '#6b7280'
        ],
        'dark' => [
            'name' => 'Dark Mode',
            'primary' => '#374151',
            'secondary' => '#6b7280',
            'accent' => '#f59e0b',
            'success' => '#10b981',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
            'dark' => '#111827',
            'light' => '#1f2937',
            'background' => 'linear-gradient(135deg, #1f2937 0%, #111827 100%)',
            'sidebar_gradient' => 'linear-gradient(180deg, #374151 0%, #111827 100%)',
            'card_background' => 'rgba(31, 41, 55, 0.95)',
            'text_primary' => '#f9fafb',
            'text_secondary' => '#d1d5db'
        ],
        'purple' => [
            'name' => 'Purple Theme',
            'primary' => '#7c3aed',
            'secondary' => '#a855f7',
            'accent' => '#ec4899',
            'success' => '#10b981',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
            'dark' => '#581c87',
            'light' => '#faf5ff',
            'background' => 'linear-gradient(135deg, #c084fc 0%, #7c3aed 100%)',
            'sidebar_gradient' => 'linear-gradient(180deg, #7c3aed 0%, #581c87 100%)',
            'card_background' => 'rgba(255, 255, 255, 0.95)',
            'text_primary' => '#1f2937',
            'text_secondary' => '#6b7280'
        ],
        'green' => [
            'name' => 'Nature Green',
            'primary' => '#059669',
            'secondary' => '#10b981',
            'accent' => '#f59e0b',
            'success' => '#10b981',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
            'dark' => '#064e3b',
            'light' => '#f0fdf4',
            'background' => 'linear-gradient(135deg, #34d399 0%, #059669 100%)',
            'sidebar_gradient' => 'linear-gradient(180deg, #059669 0%, #064e3b 100%)',
            'card_background' => 'rgba(255, 255, 255, 0.95)',
            'text_primary' => '#1f2937',
            'text_secondary' => '#6b7280'
        ],
        'orange' => [
            'name' => 'Sunset Orange',
            'primary' => '#ea580c',
            'secondary' => '#fb923c',
            'accent' => '#dc2626',
            'success' => '#10b981',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
            'dark' => '#9a3412',
            'light' => '#fff7ed',
            'background' => 'linear-gradient(135deg, #fb923c 0%, #ea580c 100%)',
            'sidebar_gradient' => 'linear-gradient(180deg, #ea580c 0%, #9a3412 100%)',
            'card_background' => 'rgba(255, 255, 255, 0.95)',
            'text_primary' => '#1f2937',
            'text_secondary' => '#6b7280'
        ],
        'red' => [
            'name' => 'Dynamic Red',
            'primary' => '#dc2626',
            'secondary' => '#ef4444',
            'accent' => '#f59e0b',
            'success' => '#10b981',
            'warning' => '#f59e0b',
            'danger' => '#dc2626',
            'dark' => '#991b1b',
            'light' => '#fef2f2',
            'background' => 'linear-gradient(135deg, #f87171 0%, #dc2626 100%)',
            'sidebar_gradient' => 'linear-gradient(180deg, #dc2626 0%, #991b1b 100%)',
            'card_background' => 'rgba(255, 255, 255, 0.95)',
            'text_primary' => '#1f2937',
            'text_secondary' => '#6b7280'
        ]
    ];

    public function getThemes(): array
    {
        return $this->themes;
    }

    public function getCurrentTheme(): string
    {
        return Cookie::get('admin_theme', 'default');
    }

    public function setTheme(string $theme): void
    {
        if (array_key_exists($theme, $this->themes)) {
            Cookie::queue('admin_theme', $theme, 60 * 24 * 30); // 30 days
        }
    }

    public function getThemeVariables(string $theme = null): array
    {
        $theme = $theme ?? $this->getCurrentTheme();
        return $this->themes[$theme] ?? $this->themes['default'];
    }

    public function generateThemeCSS(string $theme = null): string
    {
        $variables = $this->getThemeVariables($theme);
        
        $css = ':root {';
        foreach ($variables as $key => $value) {
            if ($key !== 'name') {
                $cssVar = '--theme-' . str_replace('_', '-', $key);
                $css .= "{$cssVar}: {$value};";
            }
        }
        $css .= '}';
        
        return $css;
    }
}
