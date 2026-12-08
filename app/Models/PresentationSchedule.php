<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresentationSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'conference_room_id',
        'abstract_submission_id',
        'presentation_date',
        'start_time',
        'end_time',
        'slot_order',
        'session_label',
        'session_chair',
        'notes',
        'scheduled_by',
    ];

    protected function casts(): array
    {
        return [
            'presentation_date' => 'date',
            'slot_order' => 'integer',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(ConferenceRoom::class, 'conference_room_id');
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(AbstractSubmission::class, 'abstract_submission_id');
    }

    public function scheduler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    public function formattedDate(): string
    {
        if (! $this->presentation_date) {
            return '—';
        }

        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $date = $this->presentation_date;
        $dayName = $days[$date->dayOfWeek] ?? '';
        $monthName = $months[(int) $date->month] ?? $date->format('M');

        return sprintf('%s, %d %s %s', $dayName, (int) $date->day, $monthName, $date->format('Y'));
    }

    public function effectiveSessionChair(): ?string
    {
        return filled($this->session_chair)
            ? (string) $this->session_chair
            : ($this->room?->session_chair ?: null);
    }

    public function formattedTimeRange(): string
    {
        $start = $this->start_time ? Carbon::parse($this->start_time)->format('H.i') : '—';
        $end = $this->end_time ? Carbon::parse($this->end_time)->format('H.i') : '—';

        return "{$start} – {$end}";
    }
}
