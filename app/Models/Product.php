<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'brand',
        'price', 'sale_price', 'stock', 'sizes', 'colors', 'images', 'is_active',
    ];

    protected $casts = [
        'price'      => 'decimal:2',
        'sale_price' => 'decimal:2',
        'sizes'      => 'array',
        'colors'     => 'array',
        'images'     => 'array',
        'is_active'  => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . Str::random(5);
            }
        });
    }

    // ── Relationships ──────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    // ── Scopes ─────────────────────────────────────────────────────

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * PostgreSQL Full Text Search dùng tsvector đã được index bằng GIN.
     * Dùng 'simple' dictionary để hỗ trợ tiếng Việt không dấu.
     */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        $safeTerm = implode(' & ', array_filter(array_map(
            fn($t) => trim($t),
            explode(' ', trim($term))
        )));

        return $query->whereRaw(
            "search_vector @@ to_tsquery('simple', ?)",
            [$safeTerm . ':*']
        )->orderByRaw(
            "ts_rank(search_vector, to_tsquery('simple', ?)) DESC",
            [$safeTerm . ':*']
        );
    }

    // ── Accessors ──────────────────────────────────────────────────

    public function getCurrentPriceAttribute(): float
    {
        return $this->sale_price ?? $this->price;
    }

    public function getFirstImageAttribute(): string
    {
        $images = $this->images ?? [];
        return $images[0] ?? 'https://placehold.co/400x400/e8e8e8/555?text=SunMarket';
    }

    public function getIsOnSaleAttribute(): bool
    {
        return !is_null($this->sale_price) && $this->sale_price < $this->price;
    }
}
