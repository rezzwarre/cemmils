<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const STATUS_AWAITING_PAYMENT = 'awaiting_payment';
    public const STATUS_AWAITING_CONFIRMATION = 'awaiting_confirmation';
    public const STATUS_PROOF_REJECTED = 'proof_rejected';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_READY_OR_DELIVERING = 'ready_or_delivering';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const DELIVERY_DELIVERY = 'delivery';
    public const DELIVERY_PICKUP = 'pickup';

    public const PAYMENT_TRANSFER = 'transfer';
    public const PAYMENT_COD = 'cod';

    protected $fillable = [
        'order_number',
        'user_id',
        'recipient_name',
        'recipient_phone',
        'delivery_method',
        'payment_method',
        'shipping_address',
        'subtotal',
        'shipping_fee',
        'total',
        'status',
        'payment_deadline',
        'completed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'shipping_fee' => 'integer',
            'total' => 'integer',
            'payment_deadline' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_AWAITING_PAYMENT => 'Menunggu pembayaran',
            self::STATUS_AWAITING_CONFIRMATION => 'Menunggu konfirmasi',
            self::STATUS_PROOF_REJECTED => 'Bukti ditolak',
            self::STATUS_PROCESSING => 'Diproses',
            self::STATUS_READY_OR_DELIVERING => 'Diantar / siap diambil',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AWAITING_PAYMENT => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_AWAITING_CONFIRMATION => 'bg-sky-100 text-sky-800 border-sky-200',
            self::STATUS_PROOF_REJECTED => 'bg-rose-100 text-rose-800 border-rose-200',
            self::STATUS_PROCESSING => 'bg-blue-100 text-blue-800 border-blue-200',
            self::STATUS_READY_OR_DELIVERING => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            self::STATUS_COMPLETED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_CANCELLED => 'bg-stone-200 text-stone-700 border-stone-300',
            default => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }

    public function getDeliveryLabelAttribute(): string
    {
        return $this->delivery_method === self::DELIVERY_PICKUP ? 'Ambil di tempat' : 'Diantar (wilayah terdekat)';
    }

    public function getPaymentLabelAttribute(): string
    {
        return $this->payment_method === self::PAYMENT_COD ? 'COD / Bayar di tempat' : 'Transfer Bank / E-Wallet';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function notes(): HasMany
    {
        return $this->hasMany(OrderNote::class)->oldest();
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest('created_at');
    }

    public function canUploadProof(): bool
    {
        return $this->payment_method === self::PAYMENT_TRANSFER
            && in_array($this->status, [self::STATUS_AWAITING_PAYMENT, self::STATUS_PROOF_REJECTED], true)
            && ! $this->isPaymentExpired();
    }

    public function isPaymentExpired(): bool
    {
        return $this->status === self::STATUS_AWAITING_PAYMENT
            && $this->payment_deadline !== null
            && now()->greaterThan($this->payment_deadline);
    }

    public function canChangeAddress(): bool
    {
        return ! in_array($this->status, [
            self::STATUS_READY_OR_DELIVERING,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ], true);
    }

    /**
     * Cancel expired unpaid transfer orders and restore variant stock atomically.
     */
    public function cancelIfExpired(): bool
    {
        if (! $this->isPaymentExpired()) {
            return false;
        }

        return DB::transaction(function () {
            $locked = self::whereKey($this->id)->lockForUpdate()->first();
            if (! $locked || $locked->status !== self::STATUS_AWAITING_PAYMENT) {
                return false;
            }
            if (! $locked->payment_deadline || now()->lessThanOrEqualTo($locked->payment_deadline)) {
                return false;
            }

            $locked->restoreStock();
            $locked->update([
                'status' => self::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $locked->id,
                'status' => self::STATUS_CANCELLED,
                'actor_id' => null,
                'actor_role' => 'system',
                'note' => 'Dibatalkan otomatis karena melewati batas pembayaran 24 jam.',
                'created_at' => now(),
            ]);

            $this->refresh();

            return true;
        });
    }

    public function restoreStock(): void
    {
        foreach ($this->items as $item) {
            if ($item->product_variant_id) {
                ProductVariant::whereKey($item->product_variant_id)
                    ->increment('stock', $item->quantity);
            }
        }
    }
}
