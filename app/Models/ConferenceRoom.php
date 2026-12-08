<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConferenceRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'track',
        'session_chair',
        'location',
        'capacity',
        'slot_duration_minutes',
        'break_between_slots_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'slot_duration_minutes' => 'integer',
            'break_between_slots_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(PresentationSchedule::class, 'conference_room_id')
            ->orderBy('presentation_date')
            ->orderBy('start_time');
    }

    public function displayLabel(): string
    {
        return "{$this->name} ({$this->track})";
    }
}
