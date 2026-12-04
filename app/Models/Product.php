<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'price',
        'compare_price',
        'stock',
        'low_stock_threshold',
        'status',
        'rejection_reason',
        'is_featured',
        'views',
        'sold_count',
        'rating_avg',
        'rating_count',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'stock' => 'integer',
            'low_stock_threshold' => 'integer',
            'is_featured' => 'boolean',
            'views' => 'integer',
            'sold_count' => 'integer',
            'rating_avg' => 'decimal:2',
            'rating_count' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (blank($product->slug)) {
                $product->slug = static::uniqueSlug($product->name);
            }
        });
    }

    public static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'produto';
        $slug = $base;
        $i = 2;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasMany
    {
        return $this->images()->where('is_primary', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', Review::STATUS_APPROVED)->latest();
    }

    public function allReviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE)
            ->whereHas('store', fn (Builder $q) => $q->where('status', Store::STATUS_APPROVED));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $words = preg_split('/\s+/', trim($term)) ?: [];

        return $query->where(function (Builder $q) use ($words) {
            foreach ($words as $word) {
                $q->where(function (Builder $inner) use ($word) {
                    $inner->where('name', 'like', "%{$word}%")
                        ->orWhere('short_description', 'like', "%{$word}%")
                        ->orWhere('description', 'like', "%{$word}%");
                });
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageAttribute(): ?string
    {
        $image = $this->relationLoaded('images')
            ? ($this->images->firstWhere('is_primary', true) ?? $this->images->first())
            : $this->images()->orderByDesc('is_primary')->first();

        return $image?->path;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset($this->image) : asset('assets/products/img-1.webp');
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->compare_price && (float) $this->compare_price > (float) $this->price) {
            return (int) round((1 - ((float) $this->price / (float) $this->compare_price)) * 100);
        }

        return null;
    }

    public function getRouteAttribute(): string
    {
        return route('products.show', $this);
    }

    public function toCardArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->name,
            'price' => (float) $this->price,
            'old' => $this->compare_price ? (float) $this->compare_price : null,
            'sold' => $this->sold_count > 0
                ? ($this->sold_count >= 1000 ? floor($this->sold_count / 1000).' mil+ vendidos' : $this->sold_count.' vendidos')
                : null,
            'city' => $this->store?->province,
            'store' => $this->store?->name,
            'store_url' => $this->store?->isApproved() ? route('stores.show', $this->store) : null,
            'tag' => $this->is_featured ? 'Oficial' : ($this->store?->is_official ? 'Oficial' : null),
            'image' => $this->image,
            'url' => $this->route,
            'rating' => (float) $this->rating_avg > 0 ? (float) $this->rating_avg : null,
        ];
    }
}
