<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Blue (normal) and white business logos, and which one each logo spot shows.
 * Logos come from Website Settings → Branding; an Administrator switches a
 * spot by clicking the logo (resources/views/partials/logo-picker.blade.php).
 */
class BrandLogo
{
    public const GROUP = 'logo_spots';

    /** Places a logo is shown => label. */
    public const SPOTS = [
        'admin_sidebar'   => 'Admin sidebar',
    ];

    private static array $cache = [];

    public static function url(string $variant): string
    {
        if ($variant === 'white') {
            $path = Setting::getValue('business_logo_white', 'branding') ?: 'assets/images/logo-whitelabelota.png';
        } else {
            $path = Setting::getValue('business_logo', 'branding') ?: 'assets/images/logo-whitelabelota.png';
        }
        return asset('public/' . $path);
    }

    /** Absolute file path (for dompdf). */
    public static function file(string $variant): string
    {
        $path = Setting::getValue($variant === 'white' ? 'business_logo_white' : 'business_logo', 'branding');
        $file = $path ? public_path($path) : null;
        return $file && is_file($file) ? $file : public_path($variant === 'white' ? 'assets/images/logo-whitelabelota.png' : 'assets/images/logo-whitelabelota.png');
    }

    public static function variant(string $spot): string
    {
        return self::$cache[$spot] ??= (Setting::getValue($spot, self::GROUP) === 'white' ? 'white' : 'blue');
    }

    public static function src(string $spot): string
    {
        return static::url(static::variant($spot));
    }

    public static function canEdit(): bool
    {
        $user = auth()->user();
        return $user && $user->isAdmin();
    }

    /** Extra <img> attributes that make the logo clickable for an Administrator. */
    public static function attrs(string $spot): string
    {
        if (!static::canEdit() || !isset(self::SPOTS[$spot])) {
            return '';
        }
        return ' data-logo-spot="' . $spot . '" data-logo-variant="' . static::variant($spot) . '" tabindex="0" role="button" title="Click to switch white / blue logo" aria-label="' . e(self::SPOTS[$spot]) . ' logo — click to switch white or blue"';
    }
}
