<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'active',
        'sort_order',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function getImageUrlAttribute(): string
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

        return asset('images/' . ($this->slug ? 'product-' . $this->slug . '.svg' : 'product-placeholder.svg'));
    }
}
