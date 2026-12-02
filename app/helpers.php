<?php

if (!function_exists('getInitials')) {
    function getInitials(string $name): string
    {
        $words = explode(' ', $name);
        $initials = '';
        
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
            if (strlen($initials) >= 2) break;
        }
        
        return $initials;
    }
}

if (!function_exists('getRandomColor')) {
    function getRandomColor(): string
    {
        $colors = [
            '#20c997', '#0d6efd', '#6f42c1', '#d63384', 
            '#fd7e14', '#ffc107', '#198754', '#0dcaf0'
        ];
        
        return $colors[array_rand($colors)];
    }
}







if (!function_exists('processImages')) {
    function processImages($content) {
        // Add responsive class to images
        $content = preg_replace('/<img(.*?)>/', '<img$1 class="img-fluid">', $content);
        // Limit image width if width attribute is too large
        $content = preg_replace_callback(
            '/<img(.*?)width="(\d+)"(.*?)>/',
            function($matches) {
                $width = min($matches[2], 1200); // Max width 1200px
                return '<img'.$matches[1].'width="'.$width.'"'.$matches[3].'>';
            },
            $content
        );
        
        return $content;
    }
}


if (!function_exists('wlo_whatsapp_url')) {
    /** wa.me link for the WhatsApp number in Admin → Website Settings → Social, or null when none is set. */
    function wlo_whatsapp_url(?string $text = null): ?string
    {
        $number = preg_replace('/\D+/', '', (string) \App\Models\Setting::getValue('whatsapp_number', 'social'));
        if (strlen($number) < 8) {
            return null;
        }
        $text ??= 'Hi! I would like a quote for the ' . config('app.name') . ' travel booking platform.';
        return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
    }
}

if (!function_exists('wlo_tracking')) {
    /** Analytics IDs for the front end: admin settings first, then .env. */
    function wlo_tracking(): array
    {
        $cfg = config('services.analytics', []);
        return array_filter([
            'ga4'      => \App\Models\Setting::getValue('google_analytics_id', 'system') ?: ($cfg['ga4_id'] ?? null),
            'gtm'      => \App\Models\Setting::getValue('google_tag_manager_id', 'system') ?: ($cfg['gtm_id'] ?? null),
            'ads'      => $cfg['google_ads_id'] ?? null,
            'lead'     => $cfg['ads_lead_label'] ?? null,
            'demo'     => $cfg['ads_demo_label'] ?? null,
            'whatsapp' => $cfg['ads_whatsapp_label'] ?? null,
        ], fn ($v) => is_string($v) && preg_match('/^[A-Za-z0-9_\-]+$/', $v));
    }
}
