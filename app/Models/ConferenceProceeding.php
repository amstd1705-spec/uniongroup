<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConferenceProceeding extends Model
{
    protected $fillable = [
        'e_isbn',
        'p_isbn',
        'abbreviation',
        'full_name',
        'conference_name',
        'publisher',
        'short_description',
        'cover_path',
        'url_proceedings',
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

    public function resolvedCover(): string
    {
        return $this->cover_path ?: 'images/covers/proceeding-icsolt.svg';
    }

    public function coverUrl(): string
    {
        return asset($this->resolvedCover());
    }

    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'e_isbn' => $this->e_isbn,
            'p_isbn' => $this->p_isbn,
            'abbreviation' => $this->abbreviation,
            'full_name' => $this->full_name,
            'conference_name' => $this->conference_name,
            'publisher' => $this->publisher,
            'short_description' => $this->short_description,
            'cover' => $this->resolvedCover(),
            'url_proceedings' => $this->url_proceedings,
            'url_indexing' => $this->url_indexing,
        ];
    }
}
