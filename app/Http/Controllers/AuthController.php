<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        $user = self::currentUser($request);
        if ($user !== null) {
            return redirect(User::homePathForRole($user['role']));
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $request->session()->forget('portal_user');

            /** @var User $user */
            $user = Auth::user();

            return redirect($user->homePath());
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
            /** @var User $user */
            $user = Auth::user();

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'role_label' => $user->roleLabel(),
                'home_path' => $user->homePath(),
            ];
        }

        $sessionUser = $request->session()->get('portal_user');
        if (is_array($sessionUser) && isset($sessionUser['role'])) {
            $sessionUser['role_label'] = User::ROLES[$sessionUser['role']] ?? ucfirst($sessionUser['role']);
            $sessionUser['home_path'] = User::homePathForRole($sessionUser['role']);

            return $sessionUser;
        }

        return null;
    }
}
