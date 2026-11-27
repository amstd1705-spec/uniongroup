<?php

namespace App\Support;

/**
 * Central source for the ICSoLT navigation tree and the content pages.
 *
 * - Menu structure:  resources/content/menu.php
 * - Page content:    resources/content/*.php (every file returns [path => page])
 */
class Site
{
    private static ?array $rawMenu = null;
    private static ?array $rawPages = null;

    /** @var array<string, array> */
    private static array $localizedMenu = [];

    /** @var array<string, array> */
    private static array $localizedPages = [];

    private const NON_TRANSLATABLE_KEYS = [
        'path',
        'href',
        'type',
        'tone',
        'enquiry_type',
        'cols',
        'highlight',
        'photo',
        'slider',
        'id',
        'external',
    ];

    public static function menu(): array
    {
        $locale = app()->getLocale();

        if (! isset(self::$localizedMenu[$locale])) {
            self::$rawMenu ??= require resource_path('content/menu.php');
            self::$localizedMenu[$locale] = self::translateNode(self::$rawMenu);
        }

        return self::$localizedMenu[$locale];
    }

    /** @return array<string, array> every content page keyed by its URL path (no leading slash) */
    public static function pages(): array
    {
        $locale = app()->getLocale();

        if (! isset(self::$localizedPages[$locale])) {
            if (self::$rawPages === null) {
                $pages = [];
                foreach (glob(resource_path('content/pages-*.php')) as $file) {
                    $pages += require $file;
                }
                self::$rawPages = $pages;
            }

            self::$localizedPages[$locale] = self::translateNode(self::$rawPages);
        }

        return self::$localizedPages[$locale];
    }

    public static function page(string $path): ?array
    {
        return self::pages()[trim($path, '/')] ?? null;
    }

    public static function routeName(string $path): string
    {
        return 'page.' . str_replace('/', '.', trim($path, '/'));
    }

    /** Turn a menu/content href into a full URL. */
    public static function href(?string $href): string
    {
        if ($href === null || $href === '') {
            return '#';
        }
        if (preg_match('#^(https?:|mailto:|tel:|\#)#', $href)) {
            return $href;
        }
        if ($href === '/') {
            return route('home');
        }

        return url($href);
    }

    /**
     * Find the chain of menu nodes leading to $path (top-level ancestor first).
     *
     * @return array<int, array>
     */
    public static function trail(string $path, ?array $nodes = null): array
    {
        $path = trim($path, '/');
        foreach ($nodes ?? self::menu() as $node) {
            if (isset($node['path']) && trim($node['path'], '/') === $path) {
                return [$node];
            }
            if (! empty($node['children'])) {
                $found = self::trail($path, $node['children']);
                if ($found) {
                    return [$node, ...$found];
                }
            }
        }

        return [];
    }

    /** Whether a menu node (or any descendant) matches the given path. */
    public static function contains(array $node, string $path): bool
    {
        $path = trim($path, '/');
        if (isset($node['path']) && trim($node['path'], '/') === $path) {
            return true;
        }
        foreach ($node['children'] ?? [] as $child) {
            if (self::contains($child, $path)) {
                return true;
            }
        }

        return false;
    }

    private static function translateNode(mixed $node, ?string $key = null): mixed
    {
        if (is_array($node)) {
            $result = [];
            foreach ($node as $k => $v) {
                if (is_string($k) && in_array($k, self::NON_TRANSLATABLE_KEYS, true)) {
                    $result[$k] = $v;
                    continue;
                }
                if ($k === 'date' && is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
                    $result[$k] = $v;
                    continue;
                }
                $result[$k] = self::translateNode($v, is_string($k) ? $k : null);
            }

            return $result;
        }

        if (is_string($node) && trim($node) !== '') {
            if (
                preg_match('/^US\$\s*\d+$/', $node)
                || preg_match('/^\d{2}:\d{2}\s*[–-]\s*\d{2}:\d{2}$/', $node)
                || $node === '—'
                || filter_var($node, FILTER_VALIDATE_EMAIL)
            ) {
                return $node;
            }

            return __($node);
        }

        return $node;
    }
}
