<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConferencePartner extends Model
{
    public const CATEGORY_HOST = 'host';
    public const CATEGORY_CO_HOST = 'co_host';
    public const CATEGORY_ACADEMIC = 'academic_partner';

    public const CATEGORIES = [
        self::CATEGORY_HOST => 'Host',
        self::CATEGORY_CO_HOST => 'Co-Host',
        self::CATEGORY_ACADEMIC => 'Academic Partner',
    ];

    public const DEFAULT_ROLE_LABELS = [
        self::CATEGORY_HOST => 'Host Institution',
        self::CATEGORY_CO_HOST => 'Co-Hosting Partner',
        self::CATEGORY_ACADEMIC => 'Academic Partner',
    ];

    protected $fillable = [
        'enquiry_id',
        'category',
        'role_label',
        'name',
        'location',
        'logo_path',
        'cta_label',
        'cta_href',
        'summary',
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

    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(PublicEnquiry::class, 'enquiry_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function effectiveRoleLabel(): string
    {
        return $this->role_label ?: (self::DEFAULT_ROLE_LABELS[$this->category] ?? $this->categoryLabel());
    }

    public function resolvedLogo(): string
    {
        if ($this->logo_path) {
            return $this->logo_path;
        }

        return match ($this->category) {
            self::CATEGORY_HOST => 'images/partners/host-institution.svg',
            self::CATEGORY_CO_HOST => 'images/partners/cohost-institution.svg',
            default => 'images/partners/academic-partner.svg',
        };
    }

    public function logoUrl(): string
    {
        return asset($this->resolvedLogo());
    }

    public static function normalizeCategory(?string $raw): string
    {
        $val = strtolower(trim((string) $raw));
        if ($val === 'host') {
            return self::CATEGORY_HOST;
        }
        if (str_contains($val, 'co-host') || str_contains($val, 'co_host') || str_contains($val, 'cohost')) {
            return self::CATEGORY_CO_HOST;
        }

        return self::CATEGORY_ACADEMIC;
    }

    public function toPublicCardArray(): array
    {
        return array_filter([
            'role' => $this->effectiveRoleLabel(),
            'name' => $this->name,
            'location' => $this->location ?: null,
            'logo' => $this->resolvedLogo(),
            'summary' => $this->summary ?: null,
            'cta_label' => $this->cta_label ?: null,
            'cta_href' => $this->cta_href ?: null,
        ], fn ($v) => $v !== null);
    }
}
