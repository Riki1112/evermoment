<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'badge',
        'total_price',
        'duration_minutes',
        'crew_count',
        'turnaround_days',
        'inclusions',
        'status',
    ];

    protected $casts = [
        'total_price' => 'integer',
        'duration_minutes' => 'integer',
        'crew_count' => 'integer',
        'turnaround_days' => 'integer',
        'inclusions' => 'array',
    ];

    // Mengambil paket yang berstatus aktif
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    // Menghitung DP sebesar 50%
    public function getDpAmountAttribute(): int
    {
        return intdiv((int) $this->total_price, 2);
    }

    // Menghitung sisa pelunasan
    public function getRemainingAmountAttribute(): int
    {
        return (int) $this->total_price - $this->dp_amount;
    }
}
