<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'order_id',
        'snap_token',
        'payment_method',
        'payment_type',
        'amount',
        'transaction_status',
        'paid_at',
        'midtrans_response',
    ];

    protected $casts = [
        'amount' => 'integer',
        'paid_at' => 'datetime',
        'midtrans_response' => 'array',
    ];

    // Relasi ke booking
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    // Pemeriksaan pembayaran berhasil
    public function isSuccessful(): bool
    {
        return in_array(
            $this->transaction_status,
            ['settlement', 'capture'],
            true
        );
    }

    // Pemeriksaan pembayaran pending
    public function isPending(): bool
    {
        return $this->transaction_status === 'pending';
    }

    // Pemeriksaan pembayaran gagal
    public function isFailed(): bool
    {
        return in_array(
            $this->transaction_status,
            ['expire', 'cancel', 'deny', 'failure'],
            true
        );
    }

    // Pemeriksaan apakah transaksi sudah berakhir
    public function isFinal(): bool
    {
        return $this->isSuccessful() || $this->isFailed();
    }
}
