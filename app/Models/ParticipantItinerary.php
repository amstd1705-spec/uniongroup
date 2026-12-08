<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParticipantItinerary extends Model
{
    public const CATEGORY_CONFERENCE = 'conference_session';
    public const CATEGORY_ADDITIONAL = 'additional_program';

    protected $fillable = [
        'user_id',
        'day_label',
        'title',
        'location',
        'schedule_time',
        'category',
        'is_selected',
    ];

    protected function casts(): array
    {
        return [
            'is_selected' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
