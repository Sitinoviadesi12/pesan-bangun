<?php

namespace App\Models;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Store extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'address',
        'google_maps_url',
        'city',
        'whatsapp_number',
        'logo_path',
        'photo_path',
        'status',
        'approved_at',
        'activation_paid_at',
        'subscription_ends_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'activation_paid_at' => 'datetime',
            'subscription_ends_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(StoreSubscription::class)->latest('id');
    }

    public function hasPaidActivation(): bool
    {
        return $this->activation_paid_at !== null;
    }

    public function hasActiveSubscription(): bool
    {
        return $this->subscription_ends_at !== null
            && $this->subscription_ends_at->greaterThanOrEqualTo(today());
    }

    public function getSubscriptionStatusLabelAttribute(): string
    {
        if ($this->hasActiveSubscription()) {
            return 'Aktif';
        }

        if ($this->subscriptions()->where('status', StoreSubscription::STATUS_PENDING)->exists()) {
            return 'Menunggu Verifikasi';
        }

        if ($this->subscription_ends_at !== null) {
            return 'Berakhir';
        }

        return 'Belum Berlangganan';
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('city', 'like', "%{$term}%")
                ->orWhere('address', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    public static function normalizeWhatsappNumber(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0062')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        if (! str_starts_with($digits, '62')) {
            return null;
        }

        return strlen($digits) >= 10 && strlen($digits) <= 15 ? $digits : null;
    }

    /**
     * @return array<int, mixed>
     */
    public static function whatsappValidationRules(?int $ignoreStoreId = null): array
    {
        return [
            'nullable',
            'string',
            'max:25',
            'regex:/^[0-9+\-\s()]{9,25}$/',
            function (string $attribute, mixed $value, Closure $fail) use ($ignoreStoreId): void {
                $normalized = self::normalizeWhatsappNumber((string) $value);

                if (! $normalized) {
                    $fail('Nomor WhatsApp harus berupa nomor Indonesia yang valid (contoh: 081234567890 atau 6281234567890).');

                    return;
                }

                $adminUsesNumber = User::query()
                    ->where('role', User::ROLE_ADMIN)
                    ->whereNotNull('phone')
                    ->get()
                    ->contains(fn (User $admin): bool => self::normalizeWhatsappNumber($admin->phone) === $normalized);

                if ($adminUsesNumber) {
                    $fail('Nomor WhatsApp toko tidak boleh menggunakan nomor admin platform.');

                    return;
                }

                $duplicateExists = self::query()
                    ->when($ignoreStoreId !== null, fn (Builder $q) => $q->where('id', '!=', $ignoreStoreId))
                    ->where('whatsapp_number', $normalized)
                    ->exists();

                if ($duplicateExists) {
                    $fail('Nomor WhatsApp ini sudah terdaftar pada toko lain. Gunakan nomor WhatsApp khusus toko Anda.');
                }
            },
        ];
    }

    public function hasWhatsapp(): bool
    {
        return self::normalizeWhatsappNumber($this->whatsapp_number) !== null;
    }

    public function hasGoogleMaps(): bool
    {
        return filled($this->google_maps_url);
    }

    public function getFormattedWhatsappAttribute(): string
    {
        return self::normalizeWhatsappNumber($this->whatsapp_number) ?? 'Belum tersedia';
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $number = self::normalizeWhatsappNumber($this->whatsapp_number);

        if (! $number) {
            return null;
        }

        $message = rawurlencode("Halo {$this->name}, saya tertarik melihat produk material bangunan di Pesan Bangun.");

        return "https://wa.me/{$number}?text={$message}";
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Aktif / Disetujui',
            self::STATUS_PENDING => 'Menunggu Persetujuan',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_INACTIVE => 'Nonaktif',
            default => ucfirst((string) $this->status),
        };
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->logo_path);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->photo_path);
    }

    private function resolveMediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return Storage::url($path);
    }

    /**
     * Delete uploaded files belonging to this store, its products, and subscription proofs.
     */
    public function deleteUploadedAssets(): void
    {
        $paths = collect([$this->logo_path, $this->photo_path])
            ->merge($this->products()->pluck('image_path'))
            ->merge($this->subscriptions()->pluck('payment_proof_path'))
            ->filter(fn (?string $path): bool => $path !== null && $path !== '' && ! str_starts_with($path, 'images/'));

        foreach ($paths as $path) {
            Storage::disk('public')->delete($path);
        }
    }
}
