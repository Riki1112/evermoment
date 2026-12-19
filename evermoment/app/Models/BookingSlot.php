<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class BookingSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_date',
        'total_slots',
        'booked_slots',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
        'total_slots' => 'integer',
        'booked_slots' => 'integer',
    ];

    // Menghitung sisa slot
    public function getRemainingSlotsAttribute(): int
    {
        return max(
            0,
            $this->total_slots - $this->booked_slots
        );
    }

    // Memeriksa ketersediaan slot
    public function isAvailable(): bool
    {
        return $this->status === 'available'
            && $this->remaining_slots > 0;
    }

    // Scope mengambil tanggal yang tersedia
    public function scopeAvailable(Builder $query): Builder
    {
        return $query
            ->where('status', 'available')
            ->whereColumn('booked_slots', '<', 'total_slots');
    }

    // Mengunci dan menggunakan slot
    public function reserve(int $quantity = 1): bool
    {
        if (!$this->exists || $quantity < 1) {
            return false;
        }

        $reserved = DB::transaction(function () use ($quantity) {
            $slot = self::whereKey($this->getKey())
                ->lockForUpdate()
                ->first();

            if (
                !$slot ||
                !$slot->isAvailable() ||
                $slot->remaining_slots < $quantity
            ) {
                return false;
            }

            $slot->booked_slots += $quantity;

            $slot->status = $slot->booked_slots >= $slot->total_slots
                ? 'full'
                : 'available';

            $slot->save();

            return true;
        });

        if ($reserved) {
            $this->refresh();
        }

        return $reserved;
    }

    // Mengembalikan slot yang dilepaskan
    public function release(int $quantity = 1): bool
    {
        if (!$this->exists || $quantity < 1) {
            return false;
        }

        $released = DB::transaction(function () use ($quantity) {
            $slot = self::whereKey($this->getKey())
                ->lockForUpdate()
                ->first();

            if (!$slot || $slot->booked_slots < $quantity) {
                return false;
            }

            $slot->booked_slots -= $quantity;

            if ($slot->status !== 'closed') {
                $slot->status = $slot->booked_slots < $slot->total_slots
                    ? 'available'
                    : 'full';
            }

            $slot->save();

            return true;
        });

        if ($released) {
            $this->refresh();
        }

        return $released;
    }
}
