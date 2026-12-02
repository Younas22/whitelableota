<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

/**
 * Email is configured from Admin -> Settings -> Email (database), not from .env.
 * When a Resend API key is saved there, every Mail::send() goes through Resend
 * using the saved sender name and address.
 */
class EmailServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        try {
            if (!Schema::hasTable('settings')) {
                return;
            }

            $apiKey = Setting::getValue('resend_api_key', 'email');
            if (!$apiKey) {
                return;
            }

            config([
                'services.resend.key' => $apiKey,
                'resend.api_key'      => $apiKey,
                'mail.default'        => 'resend',
            ]);

            if ($from = Setting::getValue('sender_email', 'email')) {
                config(['mail.from.address' => $from]);
            }
            if ($name = Setting::getValue('sender_name', 'email')) {
                config(['mail.from.name' => $name]);
            }
        } catch (\Throwable $e) {
            // Database not reachable (e.g. during install) - keep .env mail settings.
        }
    }

    /**
     * Addresses that receive new contact / consultation enquiries.
     * Admin -> Settings -> Email -> "Notification Emails" (comma separated).
     */
    public static function notificationRecipients(): array
    {
        $raw = Setting::getValue('notification_emails', 'email')
            ?: Setting::getValue('contact_email', 'contact')
            ?: config('mail.from.address');

        return collect(preg_split('/[\s,;]+/', (string) $raw))
            ->map(fn ($e) => strtolower(trim($e)))
            ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values()
            ->all();
    }
}
