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
    private static ?array $menu = null;
    private static ?array $pages = null;

    public static function menu(): array
    {
        return self::$menu ??= require resource_path('content/menu.php');
    }

    /** @return array<string, array> every content page keyed by its URL path (no leading slash) */
    public static function pages(): array
    {
        if (self::$pages !== null) {
            return self::$pages;
        }

        $pages = [];
        foreach (glob(resource_path('content/pages-*.php')) as $file) {
            $pages += require $file;
        }

        return self::$pages = $pages;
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
}
