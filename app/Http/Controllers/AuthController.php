<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public const DEMO_ACCOUNTS = [
        [
            'name' => 'Super Admin ICSoLT',
            'email' => 'superadmin@icsolt-conference.org',
            'role' => User::ROLE_SUPER_ADMIN,
            'password' => 'password',
        ],
        [
            'name' => 'Dr. Reviewer ICSoLT',
            'email' => 'reviewer@icsolt-conference.org',
            'role' => User::ROLE_REVIEWER,
            'password' => 'password',
        ],
        [
            'name' => 'Peserta ICSoLT',
            'email' => 'peserta@icsolt-conference.org',
            'role' => User::ROLE_PESERTA,
            'password' => 'password',
        ],
        [
            'name' => 'Tim Keuangan ICSoLT',
            'email' => 'keuangan@icsolt-conference.org',
            'role' => User::ROLE_KEUANGAN,
            'password' => 'password',
        ],
    ];

    public function showLogin(Request $request): View|RedirectResponse
    {
        if (self::currentUser($request) !== null) {
            return redirect()->route('dashboard');
        }

        return view('auth.login', [
            'demoAccounts' => self::DEMO_ACCOUNTS,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        try {
            if (Auth::attempt($credentials, $remember)) {
                $request->session()->regenerate();
                $request->session()->forget('portal_user');

                return redirect()->intended(route('dashboard'));
            }
        } catch (\Throwable) {
            // Fall back to built-in demo accounts when the SQL database is unavailable or unmigrated.
            foreach (self::DEMO_ACCOUNTS as $account) {
                if (
                    strcasecmp($account['email'], $credentials['email']) === 0
                    && $credentials['password'] === $account['password']
                ) {
                    $request->session()->regenerate();
                    $request->session()->put('portal_user', [
                        'name' => $account['name'],
                        'email' => $account['email'],
                        'role' => $account['role'],
                    ]);

                    return redirect()->intended(route('dashboard'));
                }
            }
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => __('The provided credentials do not match our records.'),
            ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            Auth::logout();
        }

        $request->session()->forget('portal_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public static function currentUser(Request $request): ?array
    {
        if (Auth::check()) {
            $user = Auth::user();

            return [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'role_label' => $user->roleLabel(),
            ];
        }

        $sessionUser = $request->session()->get('portal_user');
        if (is_array($sessionUser) && isset($sessionUser['role'])) {
            $sessionUser['role_label'] = User::ROLES[$sessionUser['role']] ?? ucfirst($sessionUser['role']);

            return $sessionUser;
        }

        return null;
    }
}
