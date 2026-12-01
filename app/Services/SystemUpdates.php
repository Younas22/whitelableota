<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Str;

/** Pending migrations + whitelisted seeders shown in Website Settings → Database Updates. */
class SystemUpdates
{
    public const SETTING_GROUP = 'system_updates';

    private static function migrator()
    {
        return app('migrator');
    }

    /** All migrations that have not run yet, oldest first. */
    public static function pendingMigrations(): array
    {
        $migrator = static::migrator();
        $files = $migrator->getMigrationFiles(database_path('migrations'));
        $ran   = $migrator->getRepository()->repositoryExists() ? $migrator->getRepository()->getRan() : [];

        $pending = [];
        foreach (array_diff(array_keys($files), $ran) as $name) {
            $pending[] = [
                'name'  => $name,
                'label' => static::label($name),
                'date'  => static::date($name),
            ];
        }
        return $pending;
    }

    public static function ranCount(): int
    {
        $repo = static::migrator()->getRepository();
        return $repo->repositoryExists() ? count($repo->getRan()) : 0;
    }

    public static function isPendingMigration(string $name): bool
    {
        return in_array($name, array_column(static::pendingMigrations(), 'name'), true);
    }

    public static function seeders(): array
    {
        $list = [];
        foreach (config('system_updates.seeders', []) as $class => $meta) {
            if (!class_exists('Database\\Seeders\\' . $class)) {
                continue;
            }
            $list[] = $meta + ['class' => $class, 'ran_at' => Setting::getValue(static::seederKey($class), static::SETTING_GROUP)];
        }
        return $list;
    }

    public static function seederKey(string $class): string
    {
        return 'seeder_' . $class;
    }

    /** "2026_11_09_120001_add_design_to_proposals" → "Add design to proposals" */
    public static function label(string $name): string
    {
        return Str::ucfirst(str_replace('_', ' ', preg_replace('/^\d{4}_\d{2}_\d{2}_\d{6}_/', '', $name)));
    }

    public static function date(string $name): ?string
    {
        return preg_match('/^(\d{4})_(\d{2})_(\d{2})_/', $name, $m) ? "$m[1]-$m[2]-$m[3]" : null;
    }
}
