<?php

namespace App\Models;

use App\Support\Site;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SitePage extends Model
{
    public const CACHE_KEY = 'icsolt_site_pages_v1';

    protected $fillable = [
        'path',
        'section_group',
        'title',
        'eyebrow',
        'lead',
        'cta_label',
        'cta_href',
        'blocks',
        'is_customized',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'is_customized' => 'boolean',
        ];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Load all DB-stored customized pages indexed by path.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function allAsContentArray(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, 3600, function (): array {
                if (! Schema::hasTable('site_pages')) {
                    return [];
                }

                $rows = self::query()
                    ->where('is_customized', true)
                    ->get();

                $map = [];
                foreach ($rows as $row) {
                    $map[$row->path] = $row->toPageArray();
                }

                return $map;
            });
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Convert this DB record into the exact array shape expected by Site::pages() & pages.show.
     *
     * @return array<string, mixed>
     */
    public function toPageArray(): array
    {
        $page = [
            'title' => (string) $this->title,
            'eyebrow' => (string) ($this->eyebrow ?? ''),
            'lead' => (string) ($this->lead ?? ''),
            'blocks' => is_array($this->blocks) ? $this->blocks : [],
        ];

        if (filled($this->cta_label) && filled($this->cta_href)) {
            $page['cta'] = [
                'label' => (string) $this->cta_label,
                'href' => (string) $this->cta_href,
            ];
        }

        return $page;
    }

    /**
     * Seed or sync all default file-based pages into site_pages without overwriting customized pages.
     */
    public static function syncFromContentFiles(bool $forceReset = false): int
    {
        $rawPages = Site::rawContentPages();
        $synced = 0;

        foreach ($rawPages as $path => $page) {
            $existing = self::where('path', $path)->first();

            if ($existing && $existing->is_customized && ! $forceReset) {
                continue;
            }

            self::updateOrCreate(
                ['path' => $path],
                [
                    'section_group' => self::inferSectionGroup($path),
                    'title' => (string) ($page['title'] ?? $path),
                    'eyebrow' => (string) ($page['eyebrow'] ?? ''),
                    'lead' => (string) ($page['lead'] ?? ''),
                    'cta_label' => $page['cta']['label'] ?? null,
                    'cta_href' => $page['cta']['href'] ?? null,
                    'blocks' => $page['blocks'] ?? [],
                    'is_customized' => false,
                ]
            );
            $synced++;
        }

        self::clearCache();

        return $synced;
    }

    /**
     * Reset a single page back to its original content file definition.
     */
    public function resetToDefault(): bool
    {
        $raw = Site::rawContentPages()[$this->path] ?? null;
        if (! $raw) {
            return false;
        }

        $this->update([
            'title' => (string) ($raw['title'] ?? $this->path),
            'eyebrow' => (string) ($raw['eyebrow'] ?? ''),
            'lead' => (string) ($raw['lead'] ?? ''),
            'cta_label' => $raw['cta']['label'] ?? null,
            'cta_href' => $raw['cta']['href'] ?? null,
            'blocks' => $raw['blocks'] ?? [],
            'is_customized' => false,
            'updated_by' => auth()->id(),
        ]);

        self::clearCache();

        return true;
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Site::clearCache();
    }

    public static function inferSectionGroup(string $path): string
    {
        return match (true) {
            str_starts_with($path, 'conference/') => 'Conference Info',
            str_starts_with($path, 'history/') => 'History',
            str_starts_with($path, 'join/presenter/') => 'Join · Presenter',
            str_starts_with($path, 'join/attendee/') => 'Join · Attendee',
            str_starts_with($path, 'join/co-host/') => 'Join · Co-Host',
            str_starts_with($path, 'join/sponsor/') => 'Join · Sponsor',
            str_starts_with($path, 'join/') => 'Join · Lainnya',
            default => 'Halaman Utama',
        };
    }
}
