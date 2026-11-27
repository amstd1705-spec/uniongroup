<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        $supported = array_keys(config('localization.supported', []));

        abort_unless(in_array($locale, $supported, true), 404);

        $request->session()->put('locale', $locale);

        $cookie = cookie(
            config('localization.cookie', 'icsolt_locale'),
            $locale,
            60 * 24 * 365
        );

        $target = $this->resolveRedirectTarget($request);

        return redirect($target)->withCookie($cookie);
    }

    private function resolveRedirectTarget(Request $request): string
    {
        $requested = $request->query('redirect');
        if (is_string($requested) && $requested !== '' && str_starts_with($requested, '/') && ! str_starts_with($requested, '//')) {
            return url($requested);
        }

        $previous = url()->previous();
        $appHost = parse_url(url('/'), PHP_URL_HOST);
        $prevHost = parse_url($previous, PHP_URL_HOST);
        $prevPath = parse_url($previous, PHP_URL_PATH) ?: '/';

        if ($previous !== '' && $prevHost === $appHost && ! str_starts_with($prevPath, '/locale/')) {
            return $previous;
        }

        return route('home');
    }
}
