<?php

namespace App\Observers;

use App\Models\Subscription;
use App\Enums\SubscriptionStatus;

class SubscriptionObserver
{
    /**
     * Handle the Subscription "creating" event.
     */
    public function creating(Subscription $subscription): void
    {
        // Check for overlapping active subscriptions
        $this->preventOverlappingSubscriptions($subscription);
    }

    /**
     * Handle the Subscription "updating" event.
     */
    public function updating(Subscription $subscription): void
    {
        // Check for overlapping active subscriptions only if dates or status changed
        if ($subscription->isDirty(['start_date', 'end_date', 'status'])) {
            $this->preventOverlappingSubscriptions($subscription);
        }
    }

    /**
     * Prevent overlapping active subscriptions for the same member
     */
    protected function preventOverlappingSubscriptions(Subscription $subscription): void
    {
        // Only check if the subscription is active
        if ($subscription->status !== SubscriptionStatus::ACTIVE && $subscription->status !== 'active') {
            return;
        }

        $overlapping = Subscription::where('member_id', $subscription->member_id)
            ->where('id', '!=', $subscription->id ?? 0)
            ->where('status', 'active')
            ->where(function ($query) use ($subscription) {
                $query->whereBetween('start_date', [$subscription->start_date, $subscription->end_date])
                    ->orWhereBetween('end_date', [$subscription->start_date, $subscription->end_date])
                    ->orWhere(function ($q) use ($subscription) {
                        $q->where('start_date', '<=', $subscription->start_date)
                          ->where('end_date', '>=', $subscription->end_date);
                    });
            })
            ->exists();

        if ($overlapping) {
            throw new \Exception('لا يمكن إنشاء اشتراك متداخل مع اشتراك نشط آخر لنفس العضو.');
        }
    }
}
