<?php

namespace App\Observers;

use App\Models\Payment;

class PaymentObserver
{
    /**
     * Handle the Payment "creating" event.
     */
    public function creating(Payment $payment): void
    {
        $this->validatePaymentAmount($payment);
    }

    /**
     * Handle the Payment "updating" event.
     */
    public function updating(Payment $payment): void
    {
        // Only validate if amount or subscription_id changed
        if ($payment->isDirty(['amount', 'subscription_id'])) {
            $this->validatePaymentAmount($payment);
        }
    }

    /**
     * Validate payment amount doesn't exceed subscription remaining balance
     */
    protected function validatePaymentAmount(Payment $payment): void
    {
        // Skip validation if no subscription linked
        if (!$payment->subscription_id) {
            return;
        }

        $subscription = $payment->subscription;
        if (!$subscription) {
            return;
        }

        // Calculate remaining balance excluding current payment if updating
        $totalPaid = $subscription->payments()
            ->where('id', '!=', $payment->id ?? 0)
            ->sum('amount');
        
        $remainingBalance = $subscription->price - $totalPaid;

        // Validate payment amount
        if ($payment->amount <= 0) {
            throw new \Exception('يجب أن يكون مبلغ الدفع أكبر من صفر.');
        }

        if ($payment->amount > $remainingBalance) {
            throw new \Exception(
                sprintf(
                    'مبلغ الدفع (%.2f ج.م) يتجاوز المبلغ المتبقي (%.2f ج.م).',
                    $payment->amount,
                    $remainingBalance
                )
            );
        }
    }
}
