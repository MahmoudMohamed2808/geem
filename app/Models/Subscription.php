<?php

namespace App\Models;

use App\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Subscription extends Model
{
    protected $fillable = [
        'member_id',
        'membership_id',
        'start_date',
        'end_date',
        'price',
        'discount',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'status' => SubscriptionStatus::class,
    ];

    /**
     * Boot the model
     */
    protected static function booted(): void
    {
        static::saving(function ($subscription) {
            $subscription->updateStatus();
        });
    }

    /**
     * Get the member that owns the subscription
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the membership plan for this subscription
     */
    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    /**
     * Get all payments for this subscription
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Update subscription status based on dates
     */
    public function updateStatus(): void
    {
        // Don't update if manually cancelled
        if ($this->status === SubscriptionStatus::CANCELLED) {
            return;
        }

        $now = Carbon::now();
        $endDate = Carbon::parse($this->end_date);
        $daysUntilExpiry = $now->diffInDays($endDate, false);

        if ($endDate->isPast()) {
            $this->status = SubscriptionStatus::EXPIRED;
        } elseif ($daysUntilExpiry <= 7 && $daysUntilExpiry >= 0) {
            $this->status = SubscriptionStatus::EXPIRING_SOON;
        } else {
            $this->status = SubscriptionStatus::ACTIVE;
        }
    }

    /**
     * Get total paid amount for this subscription
     */
    public function getTotalPaidAttribute(): float
    {
        return $this->payments()->sum('amount');
    }

    /**
     * Get remaining balance for this subscription
     */
    public function getRemainingBalanceAttribute(): float
    {
        return max(0, $this->price - $this->total_paid);
    }

    /**
     * Check if subscription is fully paid
     */
    public function getIsFullyPaidAttribute(): bool
    {
        return $this->remaining_balance == 0;
    }

    /**
     * Get days until expiry
     */
    public function getDaysUntilExpiryAttribute(): int
    {
        return Carbon::now()->diffInDays($this->end_date, false);
    }

    /**
     * Get final price after discount
     */
    public function getFinalPriceAttribute(): float
    {
        return $this->price - $this->discount;
    }

    /**
     * Renew the subscription
     */
    public function renew(int $months = null): self
    {
        $membership = $this->membership;
        $duration = $months ?? $membership->duration_months;

        return static::create([
            'member_id' => $this->member_id,
            'membership_id' => $this->membership_id,
            'start_date' => $this->end_date->addDay(),
            'end_date' => $this->end_date->copy()->addMonths($duration),
            'price' => $membership->price,
            'discount' => 0,
            'status' => 'active',
        ]);
    }

    /**
     * Scope for active subscriptions
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where('end_date', '>=', now());
    }

    /**
     * Scope for expired subscriptions
     */
    public function scopeExpired($query)
    {
        return $query->where('status', 'expired')
                     ->orWhere('end_date', '<', now());
    }

    /**
     * Scope for expiring soon subscriptions (FIXED: correct date range)
     */
    public function scopeExpiringSoon($query)
    {
        return $query->where('status', 'expiring_soon')
                     ->where('end_date', '>=', now())
                     ->where('end_date', '<=', now()->addDays(7));
    }

    /**
     * Check if payment amount is valid (doesn't exceed remaining balance)
     */
    public function isValidPaymentAmount(float $amount): bool
    {
        return $amount > 0 && $amount <= $this->remaining_balance;
    }

    /**
     * Validation rules
     */
    public static function validationRules(): array
    {
        return [
            'member_id' => 'required|exists:members,id',
            'membership_id' => 'required|exists:memberships,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,expired,expiring_soon,cancelled',
            'notes' => 'nullable|string',
        ];
    }
}
