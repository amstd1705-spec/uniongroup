<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbstractReview extends Model
{
    use HasFactory;

    public const REC_PENDING = 'pending';
    public const REC_ACCEPT = 'accept';
    public const REC_MINOR_REVISION = 'minor_revision';
    public const REC_MAJOR_REVISION = 'major_revision';
    public const REC_REJECT = 'reject';

    public const RECOMMENDATIONS = [
        self::REC_PENDING => 'Menunggu Penilaian',
        self::REC_ACCEPT => 'Terima (Accept)',
        self::REC_MINOR_REVISION => 'Revisi Minor',
        self::REC_MAJOR_REVISION => 'Revisi Mayor',
        self::REC_REJECT => 'Tolak (Reject)',
    ];

    protected $fillable = [
        'abstract_submission_id',
        'reviewer_id',
        'originality_score',
        'methodology_score',
        'relevance_score',
        'clarity_score',
        'recommendation',
        'comments_for_author',
        'confidential_notes',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(AbstractSubmission::class, 'abstract_submission_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function averageScore(): ?float
    {
        $scores = array_filter([
            $this->originality_score,
            $this->methodology_score,
            $this->relevance_score,
            $this->clarity_score,
        ], fn ($value) => $value !== null);

        if ($scores === []) {
            return null;
        }

        return round(array_sum($scores) / count($scores), 1);
    }

    public function recommendationLabel(): string
    {
        return self::RECOMMENDATIONS[$this->recommendation] ?? ucfirst(str_replace('_', ' ', (string) $this->recommendation));
    }

    public function isCompleted(): bool
    {
        return $this->recommendation !== self::REC_PENDING && $this->reviewed_at !== null;
    }
}
