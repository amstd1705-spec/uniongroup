<?php

namespace App\Support;

/**
 * Lossless converter between ICSoLT's page block schema (rendered by resources/views/pages/blocks/*.blade.php)
 * and Filament's Forms\Components\Builder state format.
 */
class PageBlockCodec
{
    /**
     * Convert stored page blocks to Filament Builder items: [['type' => ..., 'data' => [...]], ...].
     *
     * @param  array<int, array<string, mixed>>  $blocks
     * @return array<int, array{type: string, data: array<string, mixed>}>
     */
    public static function toFormBlocks(array $blocks): array
    {
        $result = [];

        foreach ($blocks as $block) {
            $type = (string) ($block['type'] ?? 'prose');
            $data = match ($type) {
                'prose' => [
                    'heading' => $block['heading'] ?? '',
                    'paragraphs_text' => implode("\n\n", (array) ($block['paragraphs'] ?? [])),
                    'read_more_text' => implode("\n\n", (array) ($block['read_more'] ?? [])),
                ],
                'notice' => [
                    'tone' => $block['tone'] ?? 'info',
                    'text' => $block['text'] ?? '',
                ],
                'checklist' => [
                    'heading' => $block['heading'] ?? '',
                    'intro' => $block['intro'] ?? '',
                    'items_text' => implode("\n", (array) ($block['items'] ?? [])),
                ],
                'cards' => [
                    'heading' => $block['heading'] ?? '',
                    'intro' => $block['intro'] ?? '',
                    'cols' => (string) ($block['cols'] ?? 2),
                    'items' => array_map(function (array $item): array {
                        $readMore = $item['read_more'] ?? null;
                        $readMoreText = is_array($readMore) ? implode("\n", $readMore) : (string) ($readMore ?? '');

                        return [
                            'title' => $item['title'] ?? '',
                            'tag' => $item['tag'] ?? '',
                            'text' => $item['text'] ?? '',
                            'href' => $item['href'] ?? '',
                            'cta' => $item['cta'] ?? '',
                            'read_more_text' => $readMoreText,
                            'links' => $item['links'] ?? [],
                            'members' => $item['members'] ?? [],
                        ];
                    }, (array) ($block['items'] ?? [])),
                ],
                'people' => [
                    'heading' => $block['heading'] ?? '',
                    'intro' => $block['intro'] ?? '',
                    'slider' => (bool) ($block['slider'] ?? false),
                    'items' => array_map(fn (array $p): array => [
                        'name' => $p['name'] ?? '',
                        'role' => $p['role'] ?? '',
                        'affiliation' => $p['affiliation'] ?? '',
                        'talk' => $p['talk'] ?? '',
                        'photo' => $p['photo'] ?? '',
                        'read_more' => $p['read_more'] ?? '',
                    ], (array) ($block['items'] ?? [])),
                ],
                'table' => [
                    'heading' => $block['heading'] ?? '',
                    'sub' => $block['sub'] ?? '',
                    'intro' => $block['intro'] ?? '',
                    'head_text' => implode(' | ', (array) ($block['head'] ?? [])),
                    'rows_text' => implode("\n", array_map(
                        fn ($row) => implode(' | ', (array) $row),
                        (array) ($block['rows'] ?? [])
                    )),
                    'note' => $block['note'] ?? '',
                ],
                'steps' => [
                    'heading' => $block['heading'] ?? '',
                    'items' => array_map(fn (array $s): array => [
                        'title' => $s['title'] ?? '',
                        'text' => $s['text'] ?? '',
                    ], (array) ($block['items'] ?? [])),
                ],
                'timeline' => [
                    'heading' => $block['heading'] ?? '',
                    'items' => array_map(fn (array $t): array => [
                        'date' => $t['date'] ?? '',
                        'title' => $t['title'] ?? '',
                        'text' => $t['text'] ?? '',
                        'highlight' => (bool) ($t['highlight'] ?? false),
                    ], (array) ($block['items'] ?? [])),
                ],
                'facts' => [
                    'heading' => $block['heading'] ?? '',
                    'items' => array_map(fn ($pair): array => [
                        'label' => is_array($pair) ? (string) ($pair[0] ?? $pair['label'] ?? '') : '',
                        'value' => is_array($pair) ? (string) ($pair[1] ?? $pair['value'] ?? '') : '',
                    ], (array) ($block['items'] ?? [])),
                ],
                'faq' => [
                    'heading' => $block['heading'] ?? '',
                    'items' => array_map(fn (array $f): array => [
                        'q' => $f['q'] ?? '',
                        'a' => $f['a'] ?? '',
                    ], (array) ($block['items'] ?? [])),
                ],
                'news' => [
                    'items' => array_map(fn (array $n): array => [
                        'date' => $n['date'] ?? now()->toDateString(),
                        'tag' => $n['tag'] ?? '',
                        'title' => $n['title'] ?? '',
                        'summary' => $n['summary'] ?? '',
                        'body' => $n['body'] ?? '',
                        'href' => $n['href'] ?? '',
                        'cta' => $n['cta'] ?? '',
                    ], (array) ($block['items'] ?? [])),
                ],
                'excursion_planner' => [
                    'heading' => $block['heading'] ?? '',
                    'intro' => $block['intro'] ?? '',
                    'items' => array_map(fn (array $e): array => [
                        'title' => $e['title'] ?? '',
                        'day' => $e['day'] ?? '',
                        'duration' => $e['duration'] ?? '',
                        'text' => $e['text'] ?? '',
                    ], (array) ($block['items'] ?? [])),
                ],
                'links' => [
                    'heading' => $block['heading'] ?? '',
                    'items' => array_map(fn (array $l): array => [
                        'label' => $l['label'] ?? '',
                        'href' => $l['href'] ?? '',
                    ], (array) ($block['items'] ?? [])),
                ],
                'form' => [
                    'enquiry_type' => $block['enquiry_type'] ?? 'contact',
                    'id' => $block['id'] ?? '',
                    'heading' => $block['heading'] ?? '',
                    'intro' => $block['intro'] ?? '',
                    'default_partner_role' => $block['default_partner_role'] ?? '',
                ],
                'partners' => [
                    'heading' => $block['heading'] ?? '',
                    'intro' => $block['intro'] ?? '',
                    'groups' => array_map(fn (array $g): array => [
                        'kicker' => $g['kicker'] ?? '',
                        'title' => $g['title'] ?? '',
                        'layout' => $g['layout'] ?? 'grid',
                        'description' => $g['description'] ?? '',
                        'items' => array_map(fn (array $it): array => [
                            'name' => $it['name'] ?? '',
                            'role' => $it['role'] ?? '',
                            'location' => $it['location'] ?? '',
                            'logo' => $it['logo'] ?? '',
                            'summary' => $it['summary'] ?? '',
                            'cta_label' => $it['cta_label'] ?? '',
                            'cta_href' => $it['cta_href'] ?? '',
                        ], (array) ($g['items'] ?? [])),
                    ], (array) ($block['groups'] ?? [])),
                ],
                'gallery' => [
                    'heading' => $block['heading'] ?? '',
                    'intro' => $block['intro'] ?? '',
                    'items' => array_map(fn (array $p): array => [
                        'image' => $p['image'] ?? '',
                        'title' => $p['title'] ?? '',
                        'caption' => $p['caption'] ?? '',
                        'date' => $p['date'] ?? '',
                    ], (array) ($block['items'] ?? [])),
                ],
                'cta_banner' => [
                    'kicker' => $block['kicker'] ?? '',
                    'heading' => $block['heading'] ?? '',
                    'text' => $block['text'] ?? '',
                    'primary_label' => $block['primary']['label'] ?? '',
                    'primary_href' => $block['primary']['href'] ?? '',
                    'secondary_label' => $block['secondary']['label'] ?? '',
                    'secondary_href' => $block['secondary']['href'] ?? '',
                ],
                default => $block,
            };

            $result[] = [
                'type' => $type,
                'data' => $data,
            ];
        }

        return $result;
    }

    /**
     * Convert Filament Builder state back into the clean page block array used by Blade views.
     *
     * @param  array<int, array{type?: string, data?: array<string, mixed>}>  $builderBlocks
     * @return array<int, array<string, mixed>>
     */
    public static function fromFormBlocks(array $builderBlocks): array
    {
        $result = [];

        foreach ($builderBlocks as $entry) {
            $type = (string) ($entry['type'] ?? 'prose');
            $d = (array) ($entry['data'] ?? []);

            $block = match ($type) {
                'prose' => self::cleanBlock([
                    'type' => 'prose',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'paragraphs' => self::splitParagraphs($d['paragraphs_text'] ?? ''),
                    'read_more' => self::nullIfEmptyArray(self::splitParagraphs($d['read_more_text'] ?? '')),
                ]),
                'notice' => self::cleanBlock([
                    'type' => 'notice',
                    'tone' => ($d['tone'] ?? 'info') === 'important' ? 'important' : null,
                    'text' => trim((string) ($d['text'] ?? '')),
                ]),
                'checklist' => self::cleanBlock([
                    'type' => 'checklist',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'intro' => self::nullIfBlank($d['intro'] ?? null),
                    'items' => self::splitLines($d['items_text'] ?? ''),
                ]),
                'cards' => self::cleanBlock([
                    'type' => 'cards',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'intro' => self::nullIfBlank($d['intro'] ?? null),
                    'cols' => max(1, min(4, (int) ($d['cols'] ?? 2))),
                    'items' => array_values(array_map(function (array $item): array {
                        $rmLines = self::splitLines($item['read_more_text'] ?? '');
                        $readMore = count($rmLines) === 0 ? null : (count($rmLines) === 1 ? $rmLines[0] : $rmLines);

                        $links = array_values(array_filter(
                            array_map(fn (array $l): array => [
                                'label' => trim((string) ($l['label'] ?? '')),
                                'href' => trim((string) ($l['href'] ?? '')),
                            ], (array) ($item['links'] ?? [])),
                            fn (array $l): bool => $l['label'] !== '' && $l['href'] !== ''
                        ));

                        $members = array_values(array_filter(
                            array_map(fn (array $m): array => [
                                'name' => trim((string) ($m['name'] ?? '')),
                                'role' => trim((string) ($m['role'] ?? '')),
                                'affiliation' => trim((string) ($m['affiliation'] ?? '')),
                                'photo' => trim((string) ($m['photo'] ?? '')) ?: 'images/portraits/member-1.svg',
                            ], (array) ($item['members'] ?? [])),
                            fn (array $m): bool => $m['name'] !== ''
                        ));

                        return self::cleanBlock([
                            'title' => trim((string) ($item['title'] ?? '')),
                            'tag' => self::nullIfBlank($item['tag'] ?? null),
                            'text' => trim((string) ($item['text'] ?? '')),
                            'href' => self::nullIfBlank($item['href'] ?? null),
                            'cta' => self::nullIfBlank($item['cta'] ?? null),
                            'read_more' => $readMore,
                            'links' => self::nullIfEmptyArray($links),
                            'members' => self::nullIfEmptyArray($members),
                        ]);
                    }, (array) ($d['items'] ?? []))),
                ]),
                'people' => self::cleanBlock([
                    'type' => 'people',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'intro' => self::nullIfBlank($d['intro'] ?? null),
                    'slider' => ! empty($d['slider']) ? true : null,
                    'items' => array_values(array_map(fn (array $p): array => self::cleanBlock([
                        'role' => trim((string) ($p['role'] ?? '')),
                        'name' => trim((string) ($p['name'] ?? '')),
                        'affiliation' => trim((string) ($p['affiliation'] ?? '')),
                        'talk' => self::nullIfBlank($p['talk'] ?? null),
                        'photo' => self::nullIfBlank($p['photo'] ?? null),
                        'read_more' => self::nullIfBlank($p['read_more'] ?? null),
                    ]), (array) ($d['items'] ?? []))),
                ]),
                'table' => self::cleanBlock([
                    'type' => 'table',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'sub' => self::nullIfBlank($d['sub'] ?? null),
                    'intro' => self::nullIfBlank($d['intro'] ?? null),
                    'head' => array_values(array_filter(array_map('trim', explode('|', (string) ($d['head_text'] ?? ''))), fn ($v) => $v !== '')),
                    'rows' => array_values(array_map(
                        fn (string $line): array => array_map('trim', explode('|', $line)),
                        self::splitLines($d['rows_text'] ?? '')
                    )),
                    'note' => self::nullIfBlank($d['note'] ?? null),
                ]),
                'steps' => self::cleanBlock([
                    'type' => 'steps',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'items' => array_values(array_map(fn (array $s): array => [
                        'title' => trim((string) ($s['title'] ?? '')),
                        'text' => trim((string) ($s['text'] ?? '')),
                    ], (array) ($d['items'] ?? []))),
                ]),
                'timeline' => self::cleanBlock([
                    'type' => 'timeline',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'items' => array_values(array_map(fn (array $t): array => self::cleanBlock([
                        'date' => trim((string) ($t['date'] ?? '')),
                        'title' => trim((string) ($t['title'] ?? '')),
                        'text' => trim((string) ($t['text'] ?? '')),
                        'highlight' => ! empty($t['highlight']) ? true : null,
                    ]), (array) ($d['items'] ?? []))),
                ]),
                'facts' => self::cleanBlock([
                    'type' => 'facts',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'items' => array_values(array_map(fn (array $f): array => [
                        trim((string) ($f['label'] ?? '')),
                        trim((string) ($f['value'] ?? '')),
                    ], (array) ($d['items'] ?? []))),
                ]),
                'faq' => self::cleanBlock([
                    'type' => 'faq',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'items' => array_values(array_map(fn (array $f): array => [
                        'q' => trim((string) ($f['q'] ?? '')),
                        'a' => trim((string) ($f['a'] ?? '')),
                    ], (array) ($d['items'] ?? []))),
                ]),
                'news' => self::cleanBlock([
                    'type' => 'news',
                    'items' => array_values(array_map(fn (array $n): array => self::cleanBlock([
                        'date' => trim((string) ($n['date'] ?? now()->toDateString())),
                        'tag' => trim((string) ($n['tag'] ?? '')),
                        'title' => trim((string) ($n['title'] ?? '')),
                        'summary' => trim((string) ($n['summary'] ?? '')),
                        'body' => trim((string) ($n['body'] ?? '')),
                        'href' => self::nullIfBlank($n['href'] ?? null),
                        'cta' => self::nullIfBlank($n['cta'] ?? null),
                    ]), (array) ($d['items'] ?? []))),
                ]),
                'excursion_planner' => self::cleanBlock([
                    'type' => 'excursion_planner',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'intro' => self::nullIfBlank($d['intro'] ?? null),
                    'items' => array_values(array_map(fn (array $e): array => [
                        'title' => trim((string) ($e['title'] ?? '')),
                        'day' => trim((string) ($e['day'] ?? '')),
                        'duration' => trim((string) ($e['duration'] ?? '')),
                        'text' => trim((string) ($e['text'] ?? '')),
                    ], (array) ($d['items'] ?? []))),
                ]),
                'links' => self::cleanBlock([
                    'type' => 'links',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'items' => array_values(array_map(fn (array $l): array => [
                        'label' => trim((string) ($l['label'] ?? '')),
                        'href' => trim((string) ($l['href'] ?? '')),
                    ], (array) ($d['items'] ?? []))),
                ]),
                'form' => self::cleanBlock([
                    'type' => 'form',
                    'enquiry_type' => trim((string) ($d['enquiry_type'] ?? 'contact')),
                    'id' => self::nullIfBlank($d['id'] ?? null),
                    'heading' => trim((string) ($d['heading'] ?? '')),
                    'intro' => self::nullIfBlank($d['intro'] ?? null),
                    'default_partner_role' => self::nullIfBlank($d['default_partner_role'] ?? null),
                ]),
                'partners' => self::cleanBlock([
                    'type' => 'partners',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'intro' => self::nullIfBlank($d['intro'] ?? null),
                    'groups' => array_values(array_map(fn (array $g): array => self::cleanBlock([
                        'kicker' => self::nullIfBlank($g['kicker'] ?? null),
                        'title' => trim((string) ($g['title'] ?? '')),
                        'layout' => ($g['layout'] ?? 'grid') === 'featured' ? 'featured' : null,
                        'description' => self::nullIfBlank($g['description'] ?? null),
                        'items' => array_values(array_filter(
                            array_map(fn (array $it): array => self::cleanBlock([
                                'name' => trim((string) ($it['name'] ?? '')),
                                'role' => self::nullIfBlank($it['role'] ?? null),
                                'location' => self::nullIfBlank($it['location'] ?? null),
                                'logo' => trim((string) ($it['logo'] ?? '')) ?: 'images/icsolt-emblem.png',
                                'summary' => self::nullIfBlank($it['summary'] ?? null),
                                'cta_label' => self::nullIfBlank($it['cta_label'] ?? null),
                                'cta_href' => self::nullIfBlank($it['cta_href'] ?? null),
                            ]), (array) ($g['items'] ?? [])),
                            fn (array $it): bool => $it['name'] !== ''
                        )),
                    ]), (array) ($d['groups'] ?? []))),
                ]),
                'gallery' => self::cleanBlock([
                    'type' => 'gallery',
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'intro' => self::nullIfBlank($d['intro'] ?? null),
                    'items' => array_values(array_filter(
                        array_map(fn (array $p): array => self::cleanBlock([
                            'image' => trim((string) ($p['image'] ?? '')),
                            'title' => self::nullIfBlank($p['title'] ?? null),
                            'caption' => self::nullIfBlank($p['caption'] ?? null),
                            'date' => self::nullIfBlank($p['date'] ?? null),
                        ]), (array) ($d['items'] ?? [])),
                        fn (array $p): bool => $p['image'] !== ''
                    )),
                ]),
                'cta_banner' => self::cleanBlock([
                    'type' => 'cta_banner',
                    'kicker' => self::nullIfBlank($d['kicker'] ?? null),
                    'heading' => self::nullIfBlank($d['heading'] ?? null),
                    'text' => self::nullIfBlank($d['text'] ?? null),
                    'primary' => filled($d['primary_label'] ?? null) && filled($d['primary_href'] ?? null) ? [
                        'label' => trim((string) $d['primary_label']),
                        'href' => trim((string) $d['primary_href']),
                    ] : null,
                    'secondary' => filled($d['secondary_label'] ?? null) && filled($d['secondary_href'] ?? null) ? [
                        'label' => trim((string) $d['secondary_label']),
                        'href' => trim((string) $d['secondary_href']),
                    ] : null,
                ]),
                default => array_merge(['type' => $type], $d),
            };

            $result[] = $block;
        }

        return $result;
    }

    /** @return list<string> */
    private static function splitParagraphs(?string $text): array
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", (string) $text);
        $parts = preg_split('/\n{2,}/', trim($normalized)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $p) => $p !== ''));
    }

    /** @return list<string> */
    private static function splitLines(?string $text): array
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", (string) $text);
        $parts = explode("\n", $normalized);

        return array_values(array_filter(array_map('trim', $parts), fn (string $line) => $line !== ''));
    }

    private static function nullIfBlank(mixed $value): ?string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed === '' ? null : $trimmed;
    }

    /** @param array<int, mixed> $items */
    private static function nullIfEmptyArray(array $items): ?array
    {
        return $items === [] ? null : $items;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function cleanBlock(array $data): array
    {
        return array_filter($data, fn ($val) => $val !== null);
    }
}
