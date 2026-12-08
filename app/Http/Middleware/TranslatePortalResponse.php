<?php

namespace App\Http\Middleware;

use App\Support\PortalTranslator;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TranslatePortalResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $locale = app()->getLocale();
        if ($locale === 'id') {
            return $response;
        }

        if (! $request->is('portal') && ! $request->is('portal/*')) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && ! str_contains(strtolower($contentType), 'text/html')) {
            return $response;
        }

        $content = $response->getContent();
        if (is_string($content) && $content !== '') {
            $response->setContent(PortalTranslator::translateHtml($content, $locale));
        }

        return $response;
    }
}
