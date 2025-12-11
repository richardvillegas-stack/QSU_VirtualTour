<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\AdminLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // Check if superadmin user exists, if not create one
        $this->ensureSuperAdminExists();
        
        return view('auth.login');
    }

    /**
     * Ensure superadmin users exist
     */
    private function ensureSuperAdminExists()
    {
        try {
            // Ensure Cabarroguis superadmin exists
            if (!User::where('email', 'superadmin2025@gmail.com')->exists()) {
                $user = new User();
                $user->name = 'Cabarroguis Super Admin';
                $user->email = 'superadmin2025@gmail.com';
                $user->password = 'SuperAdmin@2025'; // Will be hashed by setPasswordAttribute
                $user->role = 'superadmin';
                $user->campus = 'Cabarroguis';
                $user->email_verified_at = now();
                $user->save();
                
                Log::info('Cabarroguis Super Admin user created automatically');
            }

            // Ensure Maddela superadmin exists
            if (!User::where('email', 'superadminmaddela2025@gmail.com')->exists()) {
                $user = new User();
                $user->name = 'Maddela Super Admin';
                $user->email = 'superadminmaddela2025@gmail.com';
                $user->password = 'SuperAdminMaddela@2025'; // Will be hashed by setPasswordAttribute
                $user->role = 'maddela_superadmin';
                $user->campus = 'Maddela';
                $user->email_verified_at = now();
                $user->save();
                
                Log::info('Maddela Super Admin user created automatically');
            }
        } catch (\Exception $e) {
            Log::error('Failed to ensure superadmins exist: ' . $e->getMessage());
        }
    }

    /**
     * Direct login to Cabarroguis Superadmin Panel
     */
    public function directLoginCabarroguis(Request $request): RedirectResponse
    {
        $user = User::where('email', 'superadmin2025@gmail.com')->first();

        if (!$user) {
            Log::error('Cabarroguis superadmin user not found');
            return redirect()->route('login')->with('error', 'Superadmin user not found');
        }

        // Ensure session is started before login
        if (!$request->session()->isStarted()) {
            $request->session()->start();
        }

        // Log in the user
        Auth::login($user);

        // Regenerate session to prevent session fixation attacks
        $request->session()->regenerate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        // Log the login action
        try {
            AdminLog::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'action' => 'Direct Login',
                'time' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create admin log for direct login: ' . $e->getMessage());
        }

        return redirect()->route('superadmin.dashboard')->with('success', 'Welcome to Cabarroguis Superadmin Panel!');
    }

    /**
     * Direct login to Maddela Superadmin Panel
     */
    public function directLoginMaddela(Request $request): RedirectResponse
    {
        $user = User::where('email', 'superadminmaddela2025@gmail.com')->first();

        if (!$user) {
            Log::error('Maddela superadmin user not found');
            return redirect()->route('login')->with('error', 'Superadmin user not found');
        }

        // Ensure session is started before login
        if (!$request->session()->isStarted()) {
            $request->session()->start();
        }

        // Log in the user
        Auth::login($user);

        // Regenerate session to prevent session fixation attacks
        $request->session()->regenerate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        // Log the login action
        try {
            AdminLog::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'action' => 'Direct Login',
                'time' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create admin log for direct login: ' . $e->getMessage());
        }

        return redirect()->route('superadmin.maddela.dashboard')->with('success', 'Welcome to Maddela Superadmin Panel!');
    }

    /**
     * Handle login request
     */
    public function login(Request $request): RedirectResponse
    {
        // Validate input
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email address',
            'password.required' => 'Password is required',
        ]);

        $email = $validated['email'];
        $password = $validated['password'];

        // Check if user exists
        $user = User::where('email', $email)->first();

        if (!$user) {
            Log::warning('Login attempt with non-existent email: ' . $email);
            return back()->withErrors([
                'email' => 'Invalid email or password.',
            ])->withInput($request->only('email'));
        }

        // Check password
        if (!Hash::check($password, $user->password)) {
            Log::warning('Login attempt with incorrect password for email: ' . $email);
            return back()->withErrors([
                'email' => 'Invalid email or password.',
            ])->withInput($request->only('email'));
        }

        // Ensure session is started before login
        if (!$request->session()->isStarted()) {
            $request->session()->start();
        }

        // Log in the user
        Auth::login($user, remember: $request->boolean('remember'));

        // Regenerate session to prevent session fixation attacks
        $request->session()->regenerate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        // Log the login action
        try {
            AdminLog::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'action' => 'Login',
                'time' => now(),
            ]);
        } catch (\Exception $e) {
            // Continue login even if logging fails
            Log::error('Failed to create admin log for login: ' . $e->getMessage());
        }

        // Redirect based on role
        if ($user->role === 'maddela_superadmin') {
            return redirect()->route('superadmin.maddela.dashboard')->with('success', 'Login successful! Welcome back, ' . $user->name . '!');
        } elseif (in_array($user->role, ['superadmin', 'admin'])) {
            return redirect()->route('superadmin.dashboard')->with('success', 'Login successful! Welcome back, ' . $user->name . '!');
        } else {
            // For other roles, redirect to landing page or appropriate dashboard
            return redirect()->route('landing.page')->with('success', 'Login successful! Welcome back, ' . $user->name . '!');
        }
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        
        if ($user) {
            try {
                AdminLog::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'action' => 'Logout',
                    'time' => now(),
                ]);
            } catch (\Exception $e) {
                // Continue logout even if logging fails
                Log::error('Failed to create admin log for logout: ' . $e->getMessage());
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect strictly to Superadmin Login page
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}
