<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Enums\PaymentMethod;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use App\Models\Subscription;
use Closure;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('member_id')
                    ->label('العضو')
                    ->relationship('member', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpan(2),

                Select::make('membership_id')
                    ->label('الباقة')
                    ->relationship('membership', 'name')
                    ->options(\App\Models\Membership::all()->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $membership = \App\Models\Membership::find($state);
                            if ($membership) {
                                $set('amount', $membership->price);
                                
                                $startDate = now();
                                $set('subscription_start_date', $startDate->format('Y-m-d'));
                                
                                $duration = $membership->duration_months;
                                $endDate = $startDate->copy()->addMonths($duration);
                                $set('subscription_end_date', $endDate->format('Y-m-d'));
                            }
                        }
                    })
                    ->columnSpan(1),

                TextInput::make('amount')
                    ->label('المبلغ')
                    ->required()
                    ->numeric()
                    ->prefix('ج.م')
                    ->columnSpan(1),

                DatePicker::make('subscription_start_date')
                    ->label('تاريخ بداية الاشتراك')
                    ->requiredWith('membership_id')
                    ->default(now())
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                        $membershipId = $get('membership_id');
                        if ($membershipId && $state) {
                            $membership = \App\Models\Membership::find($membershipId);
                            if ($membership) {
                                $startDate = \Carbon\Carbon::parse($state);
                                $duration = $membership->duration_months;
                                $endDate = $startDate->copy()->addMonths($duration);
                                $set('subscription_end_date', $endDate->format('Y-m-d'));
                            }
                        }
                    })
                    ->columnSpan(1),

                DatePicker::make('subscription_end_date')
                    ->label('تاريخ انتهاء الاشتراك')
                    ->requiredWith('membership_id')
                    ->columnSpan(1),

                Select::make('payment_method')
                    ->label('طريقة الدفع')
                    ->options(PaymentMethod::class)
                    ->required()
                    ->default('cash')
                    ->columnSpan(1),

                DatePicker::make('payment_date')
                    ->label('تاريخ الدفع')
                    ->required()
                    ->default(now())
                    ->columnSpan(1),

                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpan(2),
            ]);
    }
}
