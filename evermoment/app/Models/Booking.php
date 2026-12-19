<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'package_id',
        'client_name',
        'whatsapp',
        'email',
        'event_date',
        'event_location',
        'concept_notes',
        'total_price',
        'dp_amount',
        'balance_amount',
        'status',
        'slot_reserved',
        'reservation_expires_at',
    ];

    protected $casts = [
        'event_date' => 'date',
        'total_price' => 'integer',
        'dp_amount' => 'integer',
        'balance_amount' => 'integer',
        'slot_reserved' => 'boolean',
        'reservation_expires_at' => 'datetime',
    ];

    // Relasi ke paket fotografi
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    // Relasi ke slot berdasarkan tanggal acara
    public function slot(): BelongsTo
    {
        return $this->belongsTo(
            BookingSlot::class,
            'event_date',
            'event_date'
        );
    }

    // Relasi seluruh pembayaran
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Mengambil pembayaran terbaru
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    // Menghitung DP 50%
    public function calculateDpAmount(?int $totalPrice = null): int
    {
        $price = max(0, $totalPrice ?? (int) $this->total_price);

        return intdiv($price, 2);
    }

    // Menghitung sisa pelunasan
    public function calculateBalanceAmount(?int $totalPrice = null): int
    {
        $price = max(0, $totalPrice ?? (int) $this->total_price);

        return $price - intdiv($price, 2);
    }

    // Mengambil rincian pembayaran
    public function paymentBreakdown(): array
    {
        $total = (int) $this->total_price;

        return [
            'total_price' => $total,
            'dp_amount' => $this->calculateDpAmount($total),
            'balance_amount' => $this->calculateBalanceAmount($total),
        ];
    }

    // Mengisi harga berdasarkan paket yang dipilih
    public function applyPackagePrice(Package $package): void
    {
        $this->package_id = $package->id;
        $this->total_price = (int) $package->total_price;
        $this->dp_amount = $this->calculateDpAmount();
        $this->balance_amount = $this->calculateBalanceAmount();
    }

    // Mengunci satu slot tanggal secara aman
    public function reserveSlot(): bool
    {
        if (!$this->exists) {
            return false;
        }

        $reserved = DB::transaction(function () {
            $booking = self::whereKey($this->getKey())
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return false;
            }

            if ($booking->slot_reserved) {
                return true;
            }

            $slot = BookingSlot::whereDate(
                'event_date',
                $booking->event_date
            )->lockForUpdate()->first();

            if (!$slot || !$slot->isAvailable()) {
                return false;
            }

            $slot->booked_slots++;

            $slot->status = $slot->booked_slots >= $slot->total_slots
                ? 'full'
                : 'available';

            $slot->save();

            $booking->slot_reserved = true;
            $booking->save();

            return true;
        });

        if ($reserved) {
            $this->refresh();
        }

        return $reserved;
    }

    // Melepaskan slot ketika booking dibatalkan atau kedaluwarsa
    public function releaseSlot(): bool
    {
        if (!$this->exists) {
            return false;
        }

        $released = DB::transaction(function () {
            $booking = self::whereKey($this->getKey())
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return false;
            }

            if (!$booking->slot_reserved) {
                return true;
            }

            $slot = BookingSlot::whereDate(
                'event_date',
                $booking->event_date
            )->lockForUpdate()->first();

            if ($slot && $slot->booked_slots > 0) {
                $slot->booked_slots--;

                if ($slot->status !== 'closed') {
                    $slot->status = $slot->booked_slots < $slot->total_slots
                        ? 'available'
                        : 'full';
                }

                $slot->save();
            }

            $booking->slot_reserved = false;
            $booking->save();

            return true;
        });

        if ($released) {
            $this->refresh();
        }

        return $released;
    }

    // Pemeriksaan status booking
    public function isPendingPayment(): bool
    {
        return $this->status === 'pending_payment';
    }

    public function isDpPaid(): bool
    {
        return $this->status === 'dp_paid';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }
}
