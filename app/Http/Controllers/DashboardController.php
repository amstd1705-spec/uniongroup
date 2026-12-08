<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        $user = AuthController::currentUser($request);
        if ($user === null) {
            return redirect()->route('login');
        }

        return redirect(User::homePathForRole($user['role']));
    }
}
