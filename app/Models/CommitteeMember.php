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
        'Conference Chair' => 'Conference Chair',
        'Co-Chair' => 'Co-Chair',
        'Advisory' => 'Advisory',
        'Steering Committee' => 'Steering Committee',
        'Organising Committee' => 'Organising Committee',
        'Scientific Committee' => 'Scientific Committee',
    ];

    public const REVIEWER_DIVISIONS = [
        'Reviewer' => 'Reviewer',
        'Session Chair' => 'Session Chair',
    ];

    public const DIVISIONS = [
        'Conference Chair' => 'Conference Chair',
        'Co-Chair' => 'Co-Chair',
        'Advisory' => 'Advisory',
        'Steering Committee' => 'Steering Committee',
        'Organising Committee' => 'Organising Committee',
        'Scientific Committee' => 'Scientific Committee',
        'Reviewer' => 'Reviewer',
        'Session Chair' => 'Session Chair',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'academic_title',
        'email',
        'phone',
        'affiliation',
        'division',
        'role_title',
        'track',
        'bio',
        'profile_link',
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

    public function displayName(): string
    {
        $title = trim((string) $this->academic_title);
        $name = trim((string) $this->name);
        if ($title === '') {
            return $name;
        }
        if (str_contains(strtolower($name), strtolower($title))) {
            return $name;
        }

        $prefixPattern = '/^(prof\.?|prof\.?\s*dr\.?|dr\.?|ir\.?|drs\.?|dra\.?|h\.?|hj\.?|assoc\.?\s*prof\.?|asst\.?\s*prof\.?|mr\.?|mrs\.?|ms\.?)$/i';
        if (preg_match($prefixPattern, $title) === 1) {
            return $title . ' ' . $name;
        }

        return $name . ', ' . $title;
    }

    public function isReviewerRole(): bool
    {
        $div = strtolower(trim((string) $this->division));

        return $div === 'reviewer'
            || str_contains($div, 'peer reviewer')
            || str_contains($div, 'session chair')
            || str_contains($div, 'moderator');
    }

    public function scopeOnlyReviewers($query)
    {
        return $query->where(function ($q) {
            $q->whereRaw('LOWER(division) = ?', ['reviewer'])
                ->orWhereRaw('LOWER(division) LIKE ?', ['%peer reviewer%'])
                ->orWhereRaw('LOWER(division) LIKE ?', ['%session chair%'])
                ->orWhereRaw('LOWER(division) LIKE ?', ['%moderator%']);
        });
    }

    public function scopeOnlyCommittee($query)
    {
        return $query->where(function ($q) {
            $q->whereRaw('LOWER(division) != ?', ['reviewer'])
                ->whereRaw('LOWER(division) NOT LIKE ?', ['%peer reviewer%'])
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
