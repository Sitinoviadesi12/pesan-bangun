<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    public const STOCK_AVAILABLE = 'available';

    public const STOCK_LIMITED = 'limited';

    public const STOCK_OUT_OF_STOCK = 'out_of_stock';

    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'is_simulation_price',
        'unit',
        'stock_status',
        'stock_quantity',
        'image_path',
        'is_reference_image',
        'is_featured',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock_quantity' => 'integer',
            'is_simulation_price' => 'boolean',
            'is_reference_image' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeFromApprovedStore(Builder $query): Builder
    {
        return $query->whereHas('store', function (Builder $storeQuery): void {
            $storeQuery->where('status', Store::STATUS_APPROVED);
        });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhere('unit', 'like', "%{$term}%")
                ->orWhereHas('store', function (Builder $storeQuery) use ($term): void {
                    $storeQuery->where('name', 'like', "%{$term}%");
                });
        });
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price === null) {
            return 'Harga belum tersedia';
        }

        return 'Rp '.number_format((int) $this->price, 0, ',', '.');
    }

    public function getStockLabelAttribute(): string
    {
        return match ($this->stock_status) {
            self::STOCK_AVAILABLE => 'Tersedia',
            self::STOCK_LIMITED => 'Stok Terbatas',
            self::STOCK_OUT_OF_STOCK => 'Stok Habis',
            default => 'Belum tersedia',
        };
    }

    public function getFormattedStockAttribute(): string
    {
        if ($this->stock_quantity === null) {
            return $this->stock_label;
        }

        if ($this->stock_status === self::STOCK_OUT_OF_STOCK) {
            return 'Stok Habis (0 '.$this->unit.')';
        }

        if ($this->stock_status === null) {
            return $this->stock_quantity.' '.$this->unit;
        }

        return "{$this->stock_label} ({$this->stock_quantity} {$this->unit})";
    }

    public function getFallbackImageUrlAttribute(): string
    {
        return $this->category?->image_url ?? asset('images/materials/semen.jpg');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://') || str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return Storage::url($this->image_path);
    }

    public function getDisplayImageUrlAttribute(): string
    {
        return $this->image_url ?? $this->fallback_image_url;
    }

    public function usesReferenceImage(): bool
    {
        return (bool) $this->is_reference_image || ! $this->image_path;
    }

    public function buildWhatsappOrderUrl(int $quantity = 1): ?string
    {
        $phone = Store::normalizeWhatsappNumber($this->store?->whatsapp_number);

        if (! $phone) {
            return null;
        }

        $qty = max(1, $quantity);
        $storeName = $this->store?->name ?? 'Mitra Toko';
        if ($this->price !== null) {
            $priceLabel = $this->is_simulation_price ? 'Harga Simulasi' : 'Harga';
            $priceNote = $this->is_simulation_price ? ' (perlu konfirmasi toko)' : '';
            $priceLine = "- {$priceLabel}: {$this->formatted_price} / {$this->unit}{$priceNote}";
        } else {
            $priceLine = '- Harga: Belum tersedia (mohon konfirmasi harga)';
        }

        $messageLines = [
            "Halo *{$storeName}*, saya tertarik memesan produk dari *Pesan Bangun*:",
            '',
            "- Produk: {$this->name}",
            $priceLine,
            "- Satuan: {$this->unit}",
            "- Jumlah Pembelian: {$qty} {$this->unit}",
        ];

        if ($this->price !== null) {
            $total = 'Rp '.number_format((int) $this->price * $qty, 0, ',', '.');
            $messageLines[] = "- Estimasi Total: {$total}";
        }

        $messageLines[] = '';
        $messageLines[] = 'Mohon informasi ketersediaan stok dan cara pemesanannya. Terima kasih.';

        $encodedMessage = rawurlencode(implode("\n", $messageLines));

        return "https://wa.me/{$phone}?text={$encodedMessage}";
    }
}
