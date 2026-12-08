<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConferenceJournal extends Model
{
    public const CAT_SOCIAL = 'social_sciences';
    public const CAT_LANGUAGES = 'languages';
    public const CAT_TOURISM = 'tourism';
    public const CAT_INTERDISCIPLINARY = 'interdisciplinary';

    public const CATEGORIES = [
        self::CAT_SOCIAL => 'Social Sciences',
        self::CAT_LANGUAGES => 'Languages',
        self::CAT_TOURISM => 'Tourism',
        self::CAT_INTERDISCIPLINARY => 'Interdisciplinary',
    ];

    protected $fillable = [
        'category',
        'e_issn',
        'p_issn',
        'abbreviation',
        'full_name',
        'publisher',
        'short_description',
        'cover_path',
        'url_journal',
        'url_current',
        'url_indexing',
        'sort_order',
        'is_visible',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function resolvedCover(): string
    {
        if ($this->cover_path) {
            return $this->cover_path;
        }

        return match ($this->category) {
            self::CAT_SOCIAL => 'images/covers/journal-social.svg',
            self::CAT_LANGUAGES => 'images/covers/journal-language.svg',
            self::CAT_TOURISM => 'images/covers/journal-tourism.svg',
            default => 'images/covers/journal-interdisciplinary.svg',
        };
    }

    public function coverUrl(): string
    {
        return asset($this->resolvedCover());
    }

    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'category_label' => $this->categoryLabel(),
            'e_issn' => $this->e_issn,
            'p_issn' => $this->p_issn,
            'abbreviation' => $this->abbreviation,
            'full_name' => $this->full_name,
            'publisher' => $this->publisher,
            'short_description' => $this->short_description,
            'cover' => $this->resolvedCover(),
            'url_journal' => $this->url_journal,
            'url_current' => $this->url_current,
            'url_indexing' => $this->url_indexing,
        ];
    }
}
