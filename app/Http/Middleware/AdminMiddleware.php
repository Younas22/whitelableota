<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin panel gate: the user must be an active panel user, and their role must
 * allow the module that owns this path (config/admin_modules.php).
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isPanelUser()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        // Deactivated while signed in → sign out now.
        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email' => 'Your account is inactive. Contact an administrator.']);
        }

        $module = self::moduleFor($request->path());
        if ($module === 'open') {
            return $next($request);
        }
        // Paths that belong to no module are for Administrators only.
        if ($module === null ? !$user->isAdmin() : !$user->canAccess($module)) {
            abort(403, 'Your role does not have access to this section.');
        }

        return $next($request);
    }

    /** Module key for a request path, 'open' for shared paths, null if unmapped. */
    public static function moduleFor(string $path): ?string
    {
        $path = trim($path, '/');
        $matches = fn (string $prefix) => $path === $prefix || str_starts_with($path, $prefix . '/');

        foreach (config('admin_modules.open', []) as $prefix) {
            if ($matches($prefix)) {
                return 'open';
            }
        }
        foreach (config('admin_modules.modules', []) as $key => $module) {
            foreach ($module['paths'] as $prefix) {
                if ($matches($prefix)) {
                    return $key;
                }
            }
        }
        return null;
    }
}
