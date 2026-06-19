<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'image_path',
        'specifications',
        'price',
        'is_featured',
        'active',
        'sort_order',
    ];

    protected $casts = [
        'specifications' => 'array',
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function quotationItems(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::creating(function (self $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        if ($this->image_path) {
            $publicStoragePath = public_path('storage/' . $this->image_path);

            if (is_file($publicStoragePath)) {
                return asset('storage/' . $this->image_path);
            }

            if (Storage::disk('public')->exists($this->image_path) && Route::has('media.public')) {
                return route('media.public', ['path' => $this->image_path]);
            }
        }

        $categorySlug = $this->category?->slug;

        $imageMap = [
            'building-materials' => 'product-building-materials.svg',
            'power-tools' => 'product-power-tools.svg',
            'plumbing' => 'product-plumbing.svg',
            'electrical' => 'product-electrical.svg',
            'granite' => 'product-placeholder.svg',
            'paint' => 'product-paint.svg',
            'fasteners' => 'product-fasteners.svg',
            'safety-equipment' => 'product-safety-equipment.svg',
            'hand-tools' => 'product-hand-tools.svg',
        ];

        return asset('images/' . ($imageMap[$categorySlug] ?? 'product-placeholder.svg'));
    }
}
