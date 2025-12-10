<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Enums\PaymentMethod;
use Faker\Core\Color;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                // Get the latest payment ID for each member
                $latestIds = \App\Models\Payment::selectRaw('MAX(id) as id')
                    ->groupBy('member_id');

                return $query->whereIn('id', $latestIds);
            })
            ->columns([
                TextColumn::make('member.name')
                    ->label('العضو')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('membership.name')
                    ->label('آخر اشتراك')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('الحالة')
                    ->state(function ($record) {
                        if (!$record->subscription_end_date) return 'غير محدد';
                        $end = \Carbon\Carbon::parse($record->subscription_end_date)->endOfDay();
                        return $end->isPast() ? 'منتهي' : 'نشط';
                    })
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'نشط' => 'success',
                        'منتهي' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('payment_method')
                    ->label('طريقة الدفع')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->color('info'),
                    

                TextColumn::make('subscription_start_date')
                    ->label('بداية الاشتراك')
                    ->date('d/m/Y'),

                TextColumn::make('subscription_end_date')
                    ->label('نهاية الاشتراك')
                    ->date('d/m/Y'),

                TextColumn::make('payment_date')
                    ->label('آخر مبلغ مدفوع')
                    ->date('d/m/Y')
                    ->sortable()
                    ->badge()
                    ->color('info'),


                TextColumn::make('remaining_amount')
                    ->label('المبلغ المتبقي')
                    ->state(function ($record) {
                        $membership = $record->membership;
                        if (!$membership) return 0;

                        $totalPaid = \App\Models\Payment::where('member_id', $record->member_id)
                            ->where('membership_id', $record->membership_id)
                            ->sum('amount');

                        $remaining = $membership->price - $totalPaid;

                        return max(0, $remaining);
                    })
                    ->money('EGP')
                    ->badge()
                    ->color(fn($state) => match (true) {
                        $state == 0 => 'success',
                        $state > 0 && $state <= 100 => 'warning',
                        $state > 100 => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('payment_method')
                    ->label('طريقة الدفع')
                    ->options(PaymentMethod::class)
                    ->native(false),
            ])
            ->actions([
                Action::make('renew')
                    ->label('تجديد')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('تجديد الاشتراك تلقائياً')
                    ->modalDescription('هل أنت متأكد من رغبتك في تجديد اشتراك هذا العضو بنفس الباقة الحالية؟ سيتم إنشاء دفعة جديدة بتاريخ اليوم.')
                    ->modalSubmitActionLabel('نعم، جدد الاشتراك')
                    ->action(function ($record) {
                        $membership = $record->membership;

                        if (!$membership) {
                            \Filament\Notifications\Notification::make()
                                ->danger()
                                ->title('خطأ')
                                ->body('لا توجد باقة مرتبطة بهذا السجل')
                                ->send();
                            return;
                        }

                        $lastEndDate = $record->subscription_end_date
                            ? \Carbon\Carbon::parse($record->subscription_end_date)
                            : now()->subDay();

                        // If expired long ago, maybe start from today? 
                        // User asked for "renew", usually implies continuity, but if expired let's assume continuity from last end date?
                        // Or maybe if expired, start from today.
                        // Let's stick to simple continuity: Last End Date + 1 Day.
                        // Wait, if last end date was 2024, and now is 2025, renewing from 2024 is weird.
                        // Better logic: If expired, start today. If active, start after end date.

                        $isExpired = $lastEndDate->isPast();
                        $newStartDate = $isExpired ? now() : $lastEndDate->copy()->addDay();

                        $newEndDate = $newStartDate->copy()->addMonths($membership->duration_months);

                        \App\Models\Payment::create([
                            'member_id' => $record->member_id,
                            'membership_id' => $record->membership_id,
                            'amount' => $membership->price,
                            'payment_method' => 'cash',
                            'payment_date' => now(),
                            'subscription_start_date' => $newStartDate,
                            'subscription_end_date' => $newEndDate,
                            'notes' => 'تجديد تلقائي سريع',
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('تم التجديد بنجاح')
                            ->body("تم تجديد الاشتراك حتى " . $newEndDate->format('d/m/Y'))
                            ->send();
                    }),

                // طريقه الدفع 

                Action::make('history')
                    ->label('سجل المدفوعات')
                    ->icon('heroicon-o-clock')
                    ->modalHeading(fn($record) => 'سجل مدفوعات ' . $record->member->name)
                    ->modalContent(fn($record) => view('filament.pages.member-payments-history', ['memberId' => $record->member_id]))
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false),

                EditAction::make()
                    ->label('تعديل'),
            ])

            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف المحدد'),
                ]),
            ]);
    }
}
