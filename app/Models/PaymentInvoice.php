<?php

namespace App\Models;

use App\Support\CurrencyRate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentInvoice extends Model
{
    use HasFactory;

    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_PENDING_VERIFICATION = 'pending_verification';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_UNPAID => 'Belum Dibayar',
        self::STATUS_PENDING_VERIFICATION => 'Menunggu Verifikasi',
        self::STATUS_VERIFIED => 'Terverifikasi',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    public const CATEGORIES = [
        'early_presenter' => ['label' => 'Early-Bird Presenter (Bali)', 'usd' => 320, 'idr' => 5120000],
        'standard_presenter' => ['label' => 'Standard Presenter (Bali)', 'usd' => 390, 'idr' => 6240000],
        'student_presenter' => ['label' => 'Student Presenter (Bali)', 'usd' => 220, 'idr' => 3520000],
        'in_person_attendee' => ['label' => 'In-Person Attendee (Bali)', 'usd' => 190, 'idr' => 3040000],
        'virtual_presenter' => ['label' => 'Virtual Presenter', 'usd' => 160, 'idr' => 2560000],
        'virtual_attendee' => ['label' => 'Virtual Attendee', 'usd' => 95, 'idr' => 1520000],
        'co_host' => ['label' => 'Institutional Co-Host', 'usd' => 1500, 'idr' => 24000000],
        'sponsor' => ['label' => 'Conference Sponsor', 'usd' => 2500, 'idr' => 40000000],
    ];

    public const PAYMENT_METHODS = [
        'bank_transfer' => 'Transfer Bank (IDR + Kode Unik)',
        'international_wire' => 'International Wire Transfer (TT)',
        'virtual_account' => 'Virtual Account',
    ];

    protected $fillable = [
        'invoice_number',
        'user_id',
        'payer_name',
        'payer_email',
        'phone_whatsapp',
        'affiliation',
        'category',
        'amount_usd',
        'base_amount_idr',
        'unique_code',
        'total_amount_idr',
        'payment_method',
        'transfer_reference',
        'transfer_date',
        'proof_note',
        'proof_file',
        'status',
        'verified_by',
        'verified_at',
        'finance_notes',
    ];

    protected function casts(): array
    {
        return [
            'transfer_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $invoice): void {
            if (empty($invoice->invoice_number)) {
                $next = (self::max('id') ?? 0) + 101;
                $invoice->invoice_number = sprintf('INV-2027-%04d', $next);
            }

            if (empty($invoice->unique_code)) {
                $invoice->unique_code = self::generateUniqueCode();
            }

            $invoice->total_amount_idr = (int) $invoice->base_amount_idr + (int) $invoice->unique_code;
        });

        static::updating(function (self $invoice): void {
            if ($invoice->isDirty(['base_amount_idr', 'unique_code'])) {
                $invoice->total_amount_idr = (int) $invoice->base_amount_idr + (int) $invoice->unique_code;
            }
        });
    }

    public static function generateUniqueCode(): int
    {
        $used = self::query()
            ->whereIn('status', [self::STATUS_UNPAID, self::STATUS_PENDING_VERIFICATION])
            ->pluck('unique_code')
            ->all();

        for ($attempt = 0; $attempt < 30; $attempt++) {
            $candidate = random_int(101, 999);
            if (! in_array($candidate, $used, true)) {
                return $candidate;
            }
        }

        return random_int(101, 999);
    }

    public static function categoryOptions(): array
    {
        return array_map(fn (array $item) => $item['label'], self::CATEGORIES);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category]['label'] ?? ucfirst(str_replace('_', ' ', (string) $this->category));
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? ucfirst(str_replace('_', ' ', (string) $this->payment_method));
    }

    public function proofUrl(): ?string
    {
        return $this->proof_file ? asset($this->proof_file) : null;
    }

    public function isProofPdf(): bool
    {
        return $this->proof_file !== null && str_ends_with(strtolower($this->proof_file), '.pdf');
    }

    public function formattedBaseIdr(): string
    {
        return 'Rp ' . number_format((int) $this->base_amount_idr, 0, ',', '.');
    }

    public function formattedTotalIdr(): string
    {
        return 'Rp ' . number_format((int) $this->total_amount_idr, 0, ',', '.');
    }

    public function formattedUniqueCode(): string
    {
        return str_pad((string) $this->unique_code, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Resolve all fee categories with USD from Website Settings and live USD->IDR conversion.
     *
     * @return array<string, array{label: string, usd: int, idr: int}>
     */
    public static function categoriesWithLiveRates(): array
    {
        $cfg = SiteSetting::allValues();
        $usdMap = [
            'early_presenter' => (int) ($cfg['fee_presenter_early'] ?? self::CATEGORIES['early_presenter']['usd']),
            'standard_presenter' => (int) ($cfg['fee_presenter_standard'] ?? self::CATEGORIES['standard_presenter']['usd']),
            'student_presenter' => (int) ($cfg['fee_student_early'] ?? self::CATEGORIES['student_presenter']['usd']),
            'in_person_attendee' => (int) ($cfg['fee_attendee_early'] ?? self::CATEGORIES['in_person_attendee']['usd']),
            'virtual_presenter' => (int) ($cfg['fee_virtual_presenter_early'] ?? self::CATEGORIES['virtual_presenter']['usd']),
            'virtual_attendee' => (int) ($cfg['fee_virtual_attendee_early'] ?? self::CATEGORIES['virtual_attendee']['usd']),
        ];

        $resolved = [];
        foreach (self::CATEGORIES as $key => $meta) {
            $usd = max(0, $usdMap[$key] ?? (int) $meta['usd']);
            $resolved[$key] = [
                'label' => $meta['label'],
                'usd' => $usd,
                'idr' => CurrencyRate::usdToIdr($usd),
            ];
        }

        return $resolved;
    }

    /**
     * Resolve a single fee category with live USD->IDR conversion.
     *
     * @return array{label: string, usd: int, idr: int}
     */
    public static function resolveCategory(string $category): array
    {
        $all = self::categoriesWithLiveRates();

        return $all[$category] ?? $all['early_presenter'];
    }
}
