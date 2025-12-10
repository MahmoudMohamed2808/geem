<?php

namespace App\Models;

use App\Enums\Gender;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'age',
        'gender',
        'address',
        'health_status',
        'notes',
    ];

    protected $casts = [
        'age' => 'integer',
        'gender' => Gender::class,
    ];

    /**
     * Get all subscriptions for the member
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get the current active subscription (based on latest payment)
     */
    public function currentActivePayment()
    {
        return $this->payments()
            ->where('subscription_end_date', '>=', now())
            ->latest('payment_date')
            ->first();
    }
    /**
     * Get all appointments for the member
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get all measurements for the member
     */
    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class)->orderBy('measured_at', 'desc');
    }

    /**
     * Get all payments made by the member
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the latest measurement
     */
    public function latestMeasurement()
    {
        return $this->measurements()->first();
    }

    /**
     * Get subscription status
     */
    public function getSubscriptionStatusAttribute(): string
    {
        $current = $this->payments()->latest('payment_date')->first();
        
        if (!$current || !$current->subscription_end_date) {
            return 'expired';
        }
        
        $endDate = \Carbon\Carbon::parse($current->subscription_end_date)->endOfDay();
        
        if ($endDate->isPast()) {
            return 'expired';
        }

        // Check if expiring in next 7 days
        if ($endDate->diffInDays(now()) <= 7) {
            return 'expiring_soon';
        }

        return 'active';
    }

    /**
     * Scope to filter active members (with active subscriptions via payments)
     */
    public function scopeActive($query)
    {
        return $query->whereHas('payments', function ($q) {
            $q->where('subscription_end_date', '>=', now()->startOfDay());
        });
    }

    /**
     * Scope to filter expired members (without active subscriptions)
     */
    public function scopeExpired($query)
    {
        return $query->whereDoesntHave('payments', function ($q) {
            $q->where('subscription_end_date', '>=', now()->startOfDay());
        });
    }

    /**
     * Scope to filter members with expiring subscriptions (next 7 days)
     */
    public function scopeExpiringSoon($query)
    {
        return $query->whereHas('payments', function ($q) {
            $q->where('subscription_end_date', '>=', now())
              ->where('subscription_end_date', '<=', now()->addDays(7));
        });
    }

    /**
     * Get total amount spent by member
     */
    public function getTotalSpentAttribute(): float
    {
        return $this->payments()->sum('amount');
    }

    /**
     * Validation rules
     */
    public static function validationRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:members,phone',
            'email' => 'nullable|email|unique:members,email',
            'age' => 'nullable|integer|min:1|max:150',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string',
            'health_status' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }
}
