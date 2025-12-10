<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'member_id',
        'subscription_id',
        'membership_id',
        'amount',
        'payment_method',
        'payment_date',
        'subscription_start_date',
        'subscription_end_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'subscription_start_date' => 'date',
        'subscription_end_date' => 'date',
        'payment_method' => PaymentMethod::class,
    ];

    /**
     * Get the member that made the payment
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the subscription this payment is for
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * Get the membership plan
     */
    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    /**
     * Scope for payments by method
     */
    public function scopeByMethod($query, string $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope for payments in date range
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    /**
     * Scope for this month's payments
     */
    public function scopeThisMonth($query)
    {
        return $query->whereYear('payment_date', now()->year)
                     ->whereMonth('payment_date', now()->month);
    }

    /**
     * Scope for today's payments
     */
    public function scopeToday($query)
    {
        return $query->whereDate('payment_date', today());
    }

    /**
     * Scope for partial payments (subscription not fully paid)
     */
    public function scopePartialPayments($query)
    {
        return $query->whereHas('subscription', function($q) {
            $q->whereRaw('(SELECT SUM(amount) FROM payments WHERE subscription_id = subscriptions.id) < subscriptions.price');
        });
    }

    /**
     * Validation rules
     */
    public static function validationRules(): array
    {
        return [
            'member_id' => 'required|exists:members,id',
            'subscription_id' => 'nullable|exists:subscriptions,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,bank_transfer,other',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ];
    }
}
