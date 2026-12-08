<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AbstractSubmission extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_REVISION_REQUIRED = 'revision_required';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draf',
        self::STATUS_SUBMITTED => 'Menunggu Penugasan Admin',
        self::STATUS_UNDER_REVIEW => 'Sedang Direview',
        self::STATUS_REVIEWED => 'Sudah Direview (Menunggu Super Admin)',
        self::STATUS_REVISION_REQUIRED => 'Perlu Revisi',
        self::STATUS_ACCEPTED => 'Diterima (OK)',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    public const TRACKS = [
        'Track 1 · Social Sciences & Cultural Studies' => 'Track 1 · Social Sciences & Cultural Studies',
        'Track 2 · Language, Linguistics & Communication' => 'Track 2 · Language, Linguistics & Communication',
        'Track 3 · Tourism, Hospitality & Destination Management' => 'Track 3 · Tourism, Hospitality & Destination Management',
        'Track 4 · Interdisciplinary & Emerging Perspectives' => 'Track 4 · Interdisciplinary & Emerging Perspectives',
    ];

    public const FORMATS = [
        'in_person_oral' => 'Presentasi Oral (Bali)',
        'in_person_poster' => 'Presentasi Poster (Bali)',
        'virtual_live' => 'Presentasi Daring Langsung',
    ];

    public static function normalizeCoAuthors(?string $raw): ?string
    {
        $parts = array_values(array_filter(
            array_map('trim', explode(',', (string) $raw)),
            fn (string $name): bool => $name !== ''
        ));

        return $parts === [] ? null : implode(', ', $parts);
    }

    protected $fillable = [
        'code',
        'user_id',
        'reviewer_id',
        'approved_by',
        'author_name',
        'author_email',
        'phone_whatsapp',
        'affiliation',
        'co_authors',
        'track',
        'title',
        'abstract_text',
        'keywords',
        'presentation_format',
        'status',
        'is_published_public',
        'submitted_at',
        'approved_at',
        'super_admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'is_published_public' => 'boolean',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $submission): void {
            if (empty($submission->code)) {
                $next = (self::max('id') ?? 0) + 101;
                $submission->code = sprintf('ABS-2027-%03d', $next);
            }

            if (empty($submission->submitted_at)) {
                $submission->submitted_at = now();
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(AbstractReview::class);
    }

    public function latestReview(): HasOne
    {
        return $this->hasOne(AbstractReview::class)->latestOfMany();
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function presentationSchedule(): HasOne
    {
        return $this->hasOne(PresentationSchedule::class, 'abstract_submission_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    public function formatLabel(): string
    {
        return self::FORMATS[$this->presentation_format] ?? (string) $this->presentation_format;
    }

    public function wordCount(): int
    {
        return str_word_count(strip_tags((string) $this->abstract_text));
    }
}
