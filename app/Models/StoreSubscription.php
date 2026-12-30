<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StoreSubscription extends Model
{
    use HasFactory;

    public const ACTIVATION_FEE = 100000;

    public const MONTHLY_FEE = 150000;

    public const TYPE_ACTIVATION = 'activation';

    public const TYPE_MONTHLY = 'monthly';

    public const TYPE_ACTIVATION_AND_MONTHLY = 'activation_and_monthly';

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'store_id',
        'type',
        'amount',
        'duration_months',
        'status',
        'payment_method',
        'payment_proof_path',
        'notes',
        'starts_at',
        'ends_at',
        'verified_at',
        'verified_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'duration_months' => 'integer',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public static function calculateAmount(string $type, int $months = 1): int
    {
        $validMonths = max(1, $months);

        return match ($type) {
            self::TYPE_ACTIVATION => self::ACTIVATION_FEE,
            self::TYPE_MONTHLY => self::MONTHLY_FEE * $validMonths,
            self::TYPE_ACTIVATION_AND_MONTHLY => self::ACTIVATION_FEE + (self::MONTHLY_FEE * $validMonths),
            default => 0,
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_ACTIVATION => 'Biaya Aktivasi Toko',
            self::TYPE_MONTHLY => 'Langganan Bulanan',
            self::TYPE_ACTIVATION_AND_MONTHLY => 'Aktivasi Toko + Langganan Bulanan',
            default => ucfirst((string) $this->type),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Verifikasi',
            self::STATUS_ACTIVE => 'Aktif / Terverifikasi',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_EXPIRED => 'Berakhir',
            default => ucfirst((string) $this->status),
        };
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp '.number_format((int) $this->amount, 0, ',', '.');
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (! $this->payment_proof_path) {
            return null;
        }

        return Storage::url($this->payment_proof_path);
    }

    /**
     * Activate this subscription record and synchronize dates on the parent store.
     */
    public function activate(?User $verifier = null, ?string $notes = null): void
    {
        DB::transaction(function () use ($verifier, $notes): void {
            /** @var Store $store */
            $store = $this->store()->lockForUpdate()->firstOrFail();

            $months = (int) $this->duration_months;
            $startsAt = $this->starts_at;
            $endsAt = $this->ends_at;

            if ($months > 0) {
                $currentEnd = $store->subscription_ends_at;
                $hasRemainingTerm = $currentEnd !== null && $currentEnd->greaterThanOrEqualTo(today());
                $baseDate = $hasRemainingTerm ? $currentEnd->copy() : today();

                $startsAt = $startsAt ?? ($hasRemainingTerm ? $currentEnd->copy()->addDay() : today());
                $endsAt = $endsAt ?? $baseDate->copy()->addMonths($months);

                $store->subscription_ends_at = $endsAt;
            }

            if (in_array($this->type, [self::TYPE_ACTIVATION, self::TYPE_ACTIVATION_AND_MONTHLY], true)) {
                $store->activation_paid_at = $store->activation_paid_at ?? now();
            }

            $store->save();

            $this->update([
                'status' => self::STATUS_ACTIVE,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'verified_at' => $this->verified_at ?? now(),
                'verified_by' => $verifier?->id ?? $this->verified_by,
                'notes' => $notes !== null && trim($notes) !== '' ? trim($notes) : $this->notes,
            ]);
        });
    }
}
