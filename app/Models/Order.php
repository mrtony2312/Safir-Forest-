<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'reference', 'name', 'first_name', 'last_name', 'company',
        'email', 'phone', 'country', 'address', 'address_2', 'city', 'state',
        'postal_code', 'notes', 'payment_method', 'total', 'status',
        'confirmation_sent_at', 'proof_uploaded_at', 'public_token', 'checkout_token',
    ];

    protected function casts(): array
    {
        return [
            'confirmation_sent_at' => 'datetime',
            'proof_uploaded_at' => 'datetime',
            'order_mail_sent_at' => 'datetime',
            'admin_notified_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'cancel_warning_sent_at' => 'datetime',
            'payment_confirmed_at' => 'datetime',
            'payment_mail_sent_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'cancel_mail_sent_at' => 'datetime',
            'amount_received' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            if (! is_string($order->public_token) || $order->public_token === '') {
                $order->public_token = Str::random(48);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_token';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function proofs(): HasMany
    {
        return $this->hasMany(PaymentProof::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function paymentConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_confirmed_by');
    }

    public function countryName(): string
    {
        $countries = config('billing.countries', []);

        return $countries[$this->country] ?? (string) $this->country;
    }

    public function provinceName(): ?string
    {
        if ($this->state === null || $this->state === '') {
            return null;
        }

        $provinces = config('billing.provinces', []);

        return $provinces[$this->state] ?? $this->state;
    }

    public function normalizedStatus(): string
    {
        return match ((string) $this->status) {
            'pending' => OrderStatus::PendingPayment->value,
            'completed' => OrderStatus::Delivered->value,
            default => (string) $this->status,
        };
    }

    public function statusLabel(): string
    {
        $status = OrderStatus::tryFrom($this->normalizedStatus());

        return $status?->customerLabel() ?? ucfirst((string) $this->status);
    }

    public function adminStatusLabel(): string
    {
        $status = OrderStatus::tryFrom($this->normalizedStatus());

        return $status?->adminLabel() ?? ucfirst((string) $this->status);
    }

    public function isBankTransfer(): bool
    {
        return in_array($this->payment_method, ['bonifico', 'vorkasse'], true);
    }

    public function acceptsPaymentProof(): bool
    {
        if (! $this->isBankTransfer() || $this->payment_confirmed_at !== null) {
            return false;
        }

        return in_array($this->normalizedStatus(), [
            OrderStatus::PendingPayment->value,
            OrderStatus::PaymentProofSubmitted->value,
            OrderStatus::PaymentVerification->value,
        ], true);
    }

    public function paymentLabel(): string
    {
        $methods = config('billing.payment_methods', []);

        return __($methods[$this->payment_method] ?? ucfirst((string) $this->payment_method));
    }
}
