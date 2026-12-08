<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommitteeMember extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING => 'Menunggu Persetujuan',
        self::STATUS_APPROVED => 'Disetujui (Aktif)',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    public const COMMITTEE_DIVISIONS = [
        'Organising Committee (Operations & Hospitality)' => 'Organising Committee (Operations & Hospitality)',
        'Advisory / Steering Contributor' => 'Advisory / Steering Contributor',
    ];

    public const REVIEWER_DIVISIONS = [
        'Scientific Committee / Peer Reviewer' => 'Scientific Committee / Peer Reviewer',
        'Session Chair / Moderator' => 'Session Chair / Moderator',
    ];

    public const DIVISIONS = [
        'Organising Committee (Operations & Hospitality)' => 'Organising Committee (Operations & Hospitality)',
        'Advisory / Steering Contributor' => 'Advisory / Steering Contributor',
        'Scientific Committee / Peer Reviewer' => 'Scientific Committee / Peer Reviewer',
        'Session Chair / Moderator' => 'Session Chair / Moderator',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'affiliation',
        'division',
        'role_title',
        'track',
        'bio',
        'photo',
        'status',
        'is_visible',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function isReviewerRole(): bool
    {
        $div = strtolower((string) $this->division);

        return str_contains($div, 'scientific')
            || str_contains($div, 'reviewer')
            || str_contains($div, 'session chair')
            || str_contains($div, 'moderator');
    }

    public function scopeOnlyReviewers($query)
    {
        return $query->where(function ($q) {
            $q->whereRaw('LOWER(division) LIKE ?', ['%scientific%'])
                ->orWhereRaw('LOWER(division) LIKE ?', ['%reviewer%'])
                ->orWhereRaw('LOWER(division) LIKE ?', ['%session chair%'])
                ->orWhereRaw('LOWER(division) LIKE ?', ['%moderator%']);
        });
    }

    public function scopeOnlyCommittee($query)
    {
        return $query->where(function ($q) {
            $q->whereRaw('LOWER(division) NOT LIKE ?', ['%scientific%'])
                ->whereRaw('LOWER(division) NOT LIKE ?', ['%reviewer%'])
                ->whereRaw('LOWER(division) NOT LIKE ?', ['%session chair%'])
                ->whereRaw('LOWER(division) NOT LIKE ?', ['%moderator%']);
        });
    }

    public function resolvedPhoto(): string
    {
        if ($this->photo && str_starts_with($this->photo, 'uploads/')) {
            return $this->photo;
        }

        if ($this->user && $this->user->profile_photo) {
            return $this->user->profile_photo;
        }

        return $this->photo ?: 'images/portraits/member-1.svg';
    }
}
