<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SystemUpdates;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Run database updates from the panel (no SSH needed on live).
 * Routes live under admin/settings/updates — a path that maps to no
 * module, so AdminMiddleware allows Administrators only.
 */
class SystemUpdateController extends Controller
{
    /** Run one pending migration. */
    public function migrate(Request $request)
    {
        $name = (string) $request->input('name');
        if (!SystemUpdates::isPendingMigration($name)) {
            return response()->json(['ok' => false, 'message' => 'This update is not pending (it may have run already). Refresh the page.'], 422);
        }

        try {
            Artisan::call('migrate', ['--path' => 'database/migrations/' . $name . '.php', '--force' => true]);
            $output = trim(Artisan::output());
        } catch (\Throwable $e) {
            Log::error('Panel migration failed', ['migration' => $name, 'error' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => 'Update failed: ' . Str::limit($e->getMessage(), 300)], 500);
        }

        if (SystemUpdates::isPendingMigration($name)) {
            return response()->json(['ok' => false, 'message' => 'Update did not complete. ' . Str::limit($output, 300)], 500);
        }

        return response()->json(['ok' => true, 'message' => SystemUpdates::label($name) . ' — done.', 'pending' => count(SystemUpdates::pendingMigrations())]);
    }

    /** Record a migration as done without running it (its table/column already exists on this server). */
    public function markDone(Request $request)
    {
        $name = (string) $request->input('name');
        if (!SystemUpdates::isPendingMigration($name)) {
            return response()->json(['ok' => false, 'message' => 'This update is not pending. Refresh the page.'], 422);
        }

        $repo = app('migrator')->getRepository();
        if (!$repo->repositoryExists()) {
            $repo->createRepository();
        }
        $repo->log($name, $repo->getNextBatchNumber());

        return response()->json(['ok' => true, 'message' => SystemUpdates::label($name) . ' — marked as done.', 'pending' => count(SystemUpdates::pendingMigrations())]);
    }

    /** Run one whitelisted seeder (config/system_updates.php). */
    public function seed(Request $request)
    {
        $class = (string) $request->input('class');
        if (!in_array($class, array_column(SystemUpdates::seeders(), 'class'), true)) {
            return response()->json(['ok' => false, 'message' => 'Unknown data update.'], 422);
        }

        try {
            Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\' . $class, '--force' => true]);
        } catch (\Throwable $e) {
            Log::error('Panel seeder failed', ['seeder' => $class, 'error' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => 'Update failed: ' . Str::limit($e->getMessage(), 300)], 500);
        }

        $at = now();
        Setting::updateOrCreate(
            ['key' => SystemUpdates::seederKey($class), 'group' => SystemUpdates::SETTING_GROUP],
            ['value' => $at->toDateTimeString(), 'type' => 'text', 'is_active' => true]
        );

        return response()->json(['ok' => true, 'message' => 'Done.', 'ran_at' => $at->format('M j, Y g:i A')]);
    }
}
