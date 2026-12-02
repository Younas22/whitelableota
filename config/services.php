<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google_ads' => [
        'conversion_id' => 'AW-18503240255',
        'conversion_label' => env('GOOGLE_ADS_CONVERSION_LABEL'),
    ],


    // Conversion tracking. GA4 / GTM IDs can also be set in Admin → Website Settings → System.
    'analytics' => [
        'ga4_id'             => env('GA4_MEASUREMENT_ID'),
        'gtm_id'             => env('GTM_CONTAINER_ID'),
        'google_ads_id'      => env('GOOGLE_ADS_ID'),            // e.g. AW-123456789
        'ads_lead_label'     => env('GOOGLE_ADS_LEAD_LABEL'),    // completed lead form
        'ads_demo_label'     => env('GOOGLE_ADS_DEMO_LABEL'),    // completed demo request
        'ads_whatsapp_label' => env('GOOGLE_ADS_WHATSAPP_LABEL'), // WhatsApp click (optional)
    ],
];
