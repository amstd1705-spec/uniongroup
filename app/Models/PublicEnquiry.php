<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicEnquiry extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_RESOLVED = 'resolved';

    public const STATUSES = [
        self::STATUS_NEW => 'Baru',
        self::STATUS_IN_PROGRESS => 'Diproses',
        self::STATUS_RESOLVED => 'Selesai',
    ];

    public const TYPES = [
        'contact' => 'Kontak Sekretariat',
        'speaker' => 'Usulan Pembicara',
        'co-host' => 'Minat Co-Host',
        'sponsor' => 'Minat Sponsor',
        'partner' => 'Minat Partner',
        'host' => 'Minat Host',
        'excursion' => 'Rencana Wisata (Additional Program)',
        'newsletter' => 'Langganan Newsletter',
    ];

    protected $fillable = [
        'enquiry_type',
        'name',
        'email',
        'phone',
        'organisation',
        'subject',
        'message',
        'metadata',
        'logo_file',
        'status',
        'admin_notes',
        'handled_by',
        'handled_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'handled_at' => 'datetime',
        ];
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->enquiry_type] ?? ucfirst((string) $this->enquiry_type);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function logoUrl(): ?string
    {
        return $this->logo_file ? asset($this->logo_file) : null;
    }
}
