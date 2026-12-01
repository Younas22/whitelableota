<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->isPanelUser() && $user->status === 'active' && ($home = $user->homeUrl())) {
                return redirect()->to($home);
            }
        }

        return view('admin.auth.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        // Rate limiting
        $key = 'login.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ]);
        }
        
        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            $home = $user->isPanelUser() ? $user->homeUrl() : null;

            if ($home && $user->status === 'active') {
                $request->session()->regenerate();
                $user->update(['last_activity' => now()]);
                RateLimiter::clear($key);

                return redirect()->intended($home);
            }

            Auth::logout();
            RateLimiter::hit($key);
            throw ValidationException::withMessages([
                'email' => match (true) {
                    !$user->isPanelUser()        => 'Access denied. Admin privileges required.',
                    $user->status !== 'active'   => 'Your account is inactive. Contact an administrator.',
                    default                      => 'Your role has no sections assigned yet. Contact an administrator.',
                },
            ]);
        }
        
        RateLimiter::hit($key);
        throw ValidationException::withMessages([
            'email' => 'These credentials do not match our records.',
        ]);
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}