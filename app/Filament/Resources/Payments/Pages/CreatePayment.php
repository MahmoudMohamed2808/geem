<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;

    protected function beforeCreate(): void
    {
        $data = $this->data;
        
        $start = \Carbon\Carbon::parse($data['subscription_start_date']);
        
        // Check if member has any active subscription that ends after the new start date
        $exists = \App\Models\Payment::where('member_id', $data['member_id'])
            ->where('subscription_end_date', '>=', $start)
            ->exists();
            
        if ($exists) {
            \Filament\Notifications\Notification::make()
                ->danger()
                ->title('خطأ في العملية')
                ->body('هذا العضو لديه اشتراك ساري بالفعل يتعارض مع تاريخ البداية المحدد')
                ->send();
                
            $this->halt();
        }
    }
}
