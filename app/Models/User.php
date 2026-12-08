<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_REVIEWER = 'reviewer';
    public const ROLE_PESERTA = 'peserta';
    public const ROLE_KEUANGAN = 'keuangan';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN => 'Super Admin',
        self::ROLE_REVIEWER => 'Reviewer',
        self::ROLE_PESERTA => 'Peserta',
        self::ROLE_KEUANGAN => 'Keuangan',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'profile_photo',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isKeuangan(): bool
    {
        return $this->role === self::ROLE_KEUANGAN;
    }

    public function isReviewer(): bool
    {
        return $this->role === self::ROLE_REVIEWER;
    }

    public function isPeserta(): bool
    {
        return $this->role === self::ROLE_PESERTA;
    }

    public function homePath(): string
    {
        return self::homePathForRole((string) $this->role);
    }

    public function avatarUrl(): ?string
    {
        if (! $this->profile_photo) {
            return null;
        }

        if (str_starts_with($this->profile_photo, 'http://') || str_starts_with($this->profile_photo, 'https://')) {
            return $this->profile_photo;
        }

        return asset($this->profile_photo);
    }

    public static function homePathForRole(string $role): string
    {
        return match ($role) {
            self::ROLE_SUPER_ADMIN => '/portal/admin',
            self::ROLE_KEUANGAN => '/portal/keuangan',
            self::ROLE_REVIEWER => '/portal/reviewer',
            default => '/portal/peserta',
        };
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst(str_replace('_', ' ', (string) $this->role));
    }

    public function abstractSubmissions(): HasMany
    {
        return $this->hasMany(AbstractSubmission::class, 'user_id');
    }

    public function assignedAbstracts(): HasMany
    {
        return $this->hasMany(AbstractSubmission::class, 'reviewer_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(AbstractReview::class, 'reviewer_id');
    }

    public function paymentInvoices(): HasMany
    {
        return $this->hasMany(PaymentInvoice::class, 'user_id');
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(ParticipantItinerary::class, 'user_id');
    }
}
