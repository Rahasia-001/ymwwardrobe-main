<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'shipping_address',
        'total_amount',
        'status',
        'payment_method',
        'snap_token',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'payment_status',
        'payment_proof',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp '.number_format($this->total_amount, 0, ',', '.');
    }

    /**
     * Derive payment_status otomatis dari status pesanan.
     * pending/cancelled → unpaid, processing/shipped/completed → paid.
     */
    public function getPaymentStatusAttribute(): string
    {
        return match ($this->status) {
            'processing', 'shipped', 'completed' => 'paid',
            default => 'unpaid',
        };
    }

    /**
     * Label status pesanan dalam bahasa Indonesia untuk UI.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'processing' => 'Sedang Dikemas',
            'shipped' => 'Dalam Pengiriman',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    /**
     * Tailwind CSS badge classes berdasarkan status pesanan.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            'processing' => 'bg-blue-50 text-blue-700 border-blue-200',
            'shipped' => 'bg-purple-50 text-purple-700 border-purple-200',
            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-stone-50 text-stone-700 border-stone-200',
        };
    }

    /**
     * Sinkronkan kolom payment_status di database berdasarkan status pesanan.
     */
    public static function derivePaymentStatus(string $status): string
    {
        return match ($status) {
            'processing', 'shipped', 'completed' => 'paid',
            default => 'unpaid',
        };
    }

    /**
     * Apakah metode pembayaran memerlukan bukti transfer manual / QRIS statis.
     */
    public function isManualPaymentMethod(): bool
    {
        return in_array($this->payment_method, ['transfer_bca', 'transfer_mandiri', 'qris', 'transfer_bank'], true);
    }

    /**
     * Apakah pelanggan dapat mengunggah bukti pembayaran untuk pesanan ini.
     */
    public function canUploadPaymentProof(): bool
    {
        return $this->status === 'pending' && $this->isManualPaymentMethod();
    }

    /**
     * Apakah pelanggan dapat membatalkan pesanan ini sendiri.
     */
    public function canBeCancelledByCustomer(): bool
    {
        return $this->status === 'pending' && empty($this->payment_proof);
    }

    /**
     * Apakah pelanggan dapat menandai pesanan dalam pengiriman sebagai selesai.
     */
    public function canBeCompletedByCustomer(): bool
    {
        return $this->status === 'shipped';
    }

    /**
     * Batas akhir pembayaran (1 x 24 jam sejak pesanan dibuat).
     */
    public function getPaymentDeadlineAttribute(): ?Carbon
    {
        return $this->created_at?->copy()->addHours(24);
    }

    /**
     * Label metode pembayaran yang mudah dibaca.
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'midtrans' => 'Midtrans Payment Gateway',
            'transfer_bca' => 'Transfer Bank BCA',
            'transfer_mandiri' => 'Transfer Bank Mandiri',
            'qris' => 'QRIS Statis',
            'cod' => 'Bayar di Tempat (COD)',
            'transfer_bank' => 'Transfer Bank',
            default => strtoupper(str_replace('_', ' ', (string) $this->payment_method)),
        };
    }
}
