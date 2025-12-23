<?php

namespace tomatexyz\GreeneryTheme;

use Filament\Panel;
use Filament\Contracts\Plugin;
use Filament\View\PanelsRenderHook;

class GreeneryThemePlugin implements Plugin
{
    public function getId(): string
    {
        return 'pelican-greenery-theme';
    }

    public const THEME_RED = [
        50 => 'oklch(0.97  0.02  28)',  // #dc5448 based
        100 => 'oklch(0.94  0.05  28)',
        200 => 'oklch(0.88  0.10  28)',
        300 => 'oklch(0.82  0.16  28)',
        400 => 'oklch(0.76  0.20  28)',
        500 => 'oklch(0.70  0.23  28)',
        600 => 'oklch(0.62  0.22  28)',
        700 => 'oklch(0.54  0.19  28)',
        800 => 'oklch(0.45  0.15  28)',
        900 => 'oklch(0.37  0.12  28)',
        950 => 'oklch(0.28  0.09  28)',
    ];

    public const THEME_GREEN = [
        50 => 'oklch(0.98  0.02  170)',  // #31604f based
        100 => 'oklch(0.95  0.04  170)',
        200 => 'oklch(0.91  0.07  170)',
        300 => 'oklch(0.86  0.10  170)',
        400 => 'oklch(0.80  0.12  170)',
        500 => 'oklch(0.73  0.13  170)',
        600 => 'oklch(0.66  0.13  170)',
        700 => 'oklch(0.57  0.12  170)',
        800 => 'oklch(0.48  0.10  170)',
        900 => 'oklch(0.40  0.08  170)',
        950 => 'oklch(0.30  0.05  170)',
    ];

    public const THEME_TEAL = [
        50 => 'oklch(0.97  0.02  100)',  // #57a88b based
        100 => 'oklch(0.94  0.04  100)',
        200 => 'oklch(0.89  0.08  100)',
        300 => 'oklch(0.84  0.12  100)',
        400 => 'oklch(0.78  0.15  100)',
        500 => 'oklch(0.72  0.17  100)',
        600 => 'oklch(0.65  0.17  100)',
        700 => 'oklch(0.56  0.15  100)',
        800 => 'oklch(0.47  0.13  100)',
        900 => 'oklch(0.39  0.10  100)',
        950 => 'oklch(0.29  0.07  100)',
    ];

    public const THEME_YELLOW = [
        50 => 'oklch(0.98  0.03  85)',   // #b39d4c based
        100 => 'oklch(0.95  0.06  85)',
        200 => 'oklch(0.90  0.11  85)',
        300 => 'oklch(0.85  0.16  85)',
        400 => 'oklch(0.79  0.19  85)',
        500 => 'oklch(0.72  0.21  85)',
        600 => 'oklch(0.64  0.21  85)',
        700 => 'oklch(0.55  0.19  85)',
        800 => 'oklch(0.46  0.16  85)',
        900 => 'oklch(0.38  0.13  85)',
        950 => 'oklch(0.28  0.09  85)',
    ];

    public const THEME_GREEN_BASE = [
        50 => 'oklch(0.96  0.01  180)',  // #d4e2dc neutral
        100 => 'oklch(0.92  0.01  180)',
        200 => 'oklch(0.85  0.01  180)',
        300 => 'oklch(0.77  0.01  180)',
        400 => 'oklch(0.67  0.01  180)',
        500 => 'oklch(0.57  0.01  180)',
        600 => 'oklch(0.47  0.01  180)',
        700 => 'oklch(0.37  0.01  180)',
        800 => 'oklch(0.28  0.01  180)',
        900 => 'oklch(0.20  0.01  180)',
        950 => 'oklch(0.15  0.01  180)',
    ];

    public function register(Panel $panel): void
    {
        $colors = [
            'danger' => self::THEME_RED,
            'gray' => self::THEME_GREEN_BASE,
            'info' => self::THEME_TEAL,
            'primary' => self::THEME_GREEN,
            'success' => self::THEME_GREEN,
            'warning' => self::THEME_YELLOW,
        ];

        $panel
            ->colors($colors)
            ->darkModeBrandLogo(null)
            ->brandLogo(null)
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '
	                <style>
	                    *, ::before, ::after {
	                        border-radius: 0px !important;
	                        --border-radius: 0px !important;
	                    }

	                    .fi-btn, .fi-input, .fi-card, .fi-modal-window, .fi-dropdown-panel {
	                        border-radius: 0px !important;
	                    }
	                </style>
           		'
            );
    }

    public function boot(Panel $panel): void {}
}
