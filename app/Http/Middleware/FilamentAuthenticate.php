<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate as BaseAuthenticate;

class FilamentAuthenticate extends BaseAuthenticate
{
    public function handle($request, Closure $next, ...$guards)
    {
        $guard = Filament::auth();

        if ($guard->check()) {
            $user = $guard->user();

            if ($user instanceof User && ! $user->canAccessPanel(Filament::getCurrentPanel())) {
                return redirect($user->homePath());
            }
        }

        return parent::handle($request, $next, ...$guards);
    }

    protected function redirectTo($request): ?string
    {
        return route('login');
    }
}
