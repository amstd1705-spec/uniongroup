<?php

namespace App\Support;

class PortalTranslator
{
    /** @var array<string, array<string, string>> */
    private static array $cache = [];

    /**
     * Translate rendered portal HTML safely (visible text nodes + placeholder/title/aria-label only).
     * Never modifies script, style, textarea values, input values, or elements marked data-no-translate.
     */
    public static function translateHtml(string $html, string $locale): string
    {
        if ($locale === 'id' || $html === '') {
            return $html;
        }

        $map = self::dictionaryFor($locale);
        if (empty($map)) {
            return $html;
        }

        $pattern = '/(<script\b[^>]*>.*?<\/script>|<style\b[^>]*>.*?<\/style>|<textarea\b[^>]*>.*?<\/textarea>|<a\b[^>]*data-no-translate[^>]*>.*?<\/a>|<[^>]+>)/is';
        $parts = preg_split($pattern, $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts)) {
            return $html;
        }

        $out = '';
        foreach ($parts as $idx => $part) {
            if ($part === '') {
                continue;
            }

            if ($idx % 2 === 1) {
                if (
                    str_starts_with(strtolower($part), '<script')
                    || str_starts_with(strtolower($part), '<style')
                    || str_starts_with(strtolower($part), '<textarea')
                    || str_contains($part, 'data-no-translate')
                ) {
                    $out .= $part;
                } else {
                    $out .= preg_replace_callback(
                        '/\b(placeholder|title|aria-label)="([^"]*)"/i',
                        function (array $m) use ($map): string {
                            $decoded = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                            $translated = self::translateText($decoded, $map);

                            return $m[1] . '="' . htmlspecialchars($translated, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '"';
                        },
                        $part
                    ) ?? $part;
                }
            } else {
                if (trim($part) === '') {
                    $out .= $part;
                } else {
                    $decoded = html_entity_decode($part, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $translated = self::translateText($decoded, $map);
                    $out .= $translated === $decoded
                        ? $part
                        : htmlspecialchars($translated, ENT_NOQUOTES | ENT_HTML5, 'UTF-8');
                }
            }
        }

        return $out;
    }

    /**
     * @return array<string, string>
     */
    private static function dictionaryFor(string $locale): array
    {
        if (isset(self::$cache[$locale])) {
            return self::$cache[$locale];
        }

        $all = require resource_path('content/portal-translations.php');
        $map = $all[$locale] ?? $all['en'] ?? [];

        // Sort longest keys first so complete phrases always match before sub-phrases
        uksort($map, static fn (string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));

        return self::$cache[$locale] = $map;
    }

    /**
     * @param  array<string, string>  $map
     */
    private static function translateText(string $text, array $map): string
    {
        $normalized = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        if ($normalized === '') {
            return $text;
        }

        // Preserve leading & trailing whitespace from the original HTML node
        preg_match('/^(\s*)(.*?)(\s*)$/su', $text, $ws);
        $lead = $ws[1] ?? '';
        $trail = $ws[3] ?? '';

        // 1. Exact match on whitespace-normalized string (handles multi-line Blade text cleanly)
        if (isset($map[$normalized])) {
            return $lead . $map[$normalized] . $trail;
        }

        // 2. Count suffix pattern like "Semua (15)" or "Menunggu (2)"
        if (preg_match('/^(.+?)\s*(\(\d+\))$/u', $normalized, $m) && isset($map[trim($m[1])])) {
            return $lead . $map[trim($m[1])] . ' ' . $m[2] . $trail;
        }

        // 3. Compound UI string replacement (longest phrases first, avoiding partial-word hits)
        $result = $normalized;
        foreach ($map as $idPhrase => $targetPhrase) {
            if (str_starts_with($idPhrase, '__unit_')) {
                continue;
            }
            if (mb_strlen($idPhrase) < 4) {
                continue;
            }
            if (str_contains($result, $idPhrase)) {
                $result = str_replace($idPhrase, $targetPhrase, $result);
            }
        }

        // 4. Dynamic numeric unit patterns ("37 hal", "17 akun", "10 slot", "Kode +518")
        if (isset($map['__unit_hal__'])) {
            $result = preg_replace('/\b(\d+)\s+hal\b/u', '$1 ' . $map['__unit_hal__'], $result) ?? $result;
        }
        if (isset($map['__unit_akun__'])) {
            $result = preg_replace('/\b(\d+)\s+akun\b/u', '$1 ' . $map['__unit_akun__'], $result) ?? $result;
        }
        if (isset($map['__unit_slot__'])) {
            $result = preg_replace('/\b(\d+)\s+slot\b/u', '$1 ' . $map['__unit_slot__'], $result) ?? $result;
        }
        if (isset($map['__unit_kode__'])) {
            $result = str_replace('Kode +', $map['__unit_kode__'], $result);
        }

        return $lead . $result . $trail;
    }
}
