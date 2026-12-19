<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'client_name',
        'location',
        'concept',
        'cover_image',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Relasi portfolio dengan galeri foto
    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class)
            ->orderBy('sort_order');
    }

    // Mengambil portfolio yang sudah tayang
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
