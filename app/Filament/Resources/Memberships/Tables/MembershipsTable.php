<?php

namespace App\Filament\Resources\Memberships\Tables;

use Filament\Actions\Action as ActionsAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\Grid;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;
use App\Models\Member;
use Filament\Actions\BulkAction;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Components\Section as ComponentsSection;
use Illuminate\Database\Eloquent\Builder;


class MembershipsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(
                Member::query()
                    ->with(['subscriptions' => function ($query) {
                        $query->latest('start_date');
                    }])
                    ->whereHas('subscriptions')
            )
            ->columns([
                TextColumn::make('name')
                    ->label('اسم العضو')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->size('md')
                    ->icon('heroicon-o-user'),
                    
                TextColumn::make('phone')
                    ->label('الهاتف')
                    ->searchable()
                    ->icon('heroicon-o-phone'),
                    
                TextColumn::make('email')
                    ->label('البريد الإلكتروني')
                    ->searchable()
                    ->toggleable()
                    ->icon('heroicon-o-envelope'),
                    
                TextColumn::make('latest_subscription.start_date')
                    ->label('تاريخ آخر اشتراك')
                    ->date('Y-m-d')
                    ->sortable()
                    ->getStateUsing(fn ($record) => $record->subscriptions->first()?->start_date),
                    
                TextColumn::make('latest_subscription.end_date')
                    ->label('تاريخ الانتهاء')
                    ->date('Y-m-d')
                    ->sortable()
                    ->getStateUsing(fn ($record) => $record->subscriptions->first()?->end_date),
                    
                TextColumn::make('latest_subscription.membership.name')
                    ->label('الباقة')
                    ->badge()
                    ->color('info')
                    ->getStateUsing(fn ($record) => $record->subscriptions->first()?->membership?->name ?? '-'),
                    
                TextColumn::make('latest_subscription.status')
                    ->label('حالة الاشتراك')
                    ->badge()
                    ->getStateUsing(fn ($record) => $record->subscriptions->first()?->status),
                    
                TextColumn::make('subscriptions_count')
                    ->label('عدد الاشتراكات')
                    ->badge()
                    ->color('primary')
                    ->getStateUsing(fn ($record) => $record->subscriptions->count()),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('حالة الاشتراك')
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['value'])) {
                            $query->whereHas('subscriptions', function ($q) use ($data) {
                                $q->where('status', $data['value']);
                            });
                        }
                    }),
            ])
            ->recordActions([
                ActionsAction::make('edit')
                    ->label('تعديل')
                    ->icon('heroicon-o-pencil')
                    ->color('info')
                    ->url(fn ($record) => route('filament.admin.resources.members.edit', ['record' => $record->id])),
                    
                ActionsAction::make('view_subscriptions')
                    ->label('عرض جميع الاشتراكات')
                    ->icon('heroicon-o-eye')
                    ->color('primary')
                    ->modalHeading(fn ($record) => 'اشتراكات العضو: ' . $record->name)
                    ->modalDescription(fn ($record) => 'إجمالي الاشتراكات: ' . $record->subscriptions->count())
                    ->infolist(fn ($record) => [
                        ComponentsSection::make('الإحصائيات')
                            ->schema([
                               ComponentsGrid::make(4)
                                    ->schema([
                                        \Filament\Infolists\Components\TextEntry::make('active_count')
                                            ->label('نشطة')
                                            ->state(fn () => $record->subscriptions->where('status', 'active')->count())
                                            ->badge()
                                            ->color('success'),
                                        \Filament\Infolists\Components\TextEntry::make('expired_count')
                                            ->label('منتهية')
                                            ->state(fn () => $record->subscriptions->where('status', 'expired')->count())
                                            ->badge()
                                            ->color('danger'),
                                        \Filament\Infolists\Components\TextEntry::make('expiring_count')
                                            ->label('تنتهي قريباً')
                                            ->state(fn () => $record->subscriptions->where('status', 'expiring_soon')->count())
                                            ->badge()
                                            ->color('warning'),
                                        \Filament\Infolists\Components\TextEntry::make('total_revenue')
                                            ->label('إجمالي الإيرادات')
                                            ->state(fn () => number_format($record->subscriptions->sum('price'), 2) . ' ج.م')
                                            ->badge()
                                            ->color('info'),
                                    ]),
                            ]),
                        ComponentsSection::make('جميع الاشتراكات')
                            ->schema([
                                \Filament\Infolists\Components\RepeatableEntry::make('subscriptions')
                                    ->label('')
                                    ->state(fn () => $record->subscriptions()->with('membership')->orderBy('start_date', 'desc')->get())
                                    ->schema([
                                        ComponentsGrid::make(7)
                                            ->schema([
                                                \Filament\Infolists\Components\TextEntry::make('membership.name')
                                                    ->label('الباقة')
                                                    ->default('-'),
                                                \Filament\Infolists\Components\TextEntry::make('start_date')
                                                    ->label('من')
                                                    ->date('Y-m-d'),
                                                \Filament\Infolists\Components\TextEntry::make('end_date')
                                                    ->label('إلى')
                                                    ->date('Y-m-d'),
                                                \Filament\Infolists\Components\TextEntry::make('price')
                                                    ->label('السعر')
                                                    ->money('EGP'),
                                                \Filament\Infolists\Components\TextEntry::make('status')
                                                    ->label('الحالة')
                                                    ->badge(),
                                                \Filament\Infolists\Components\TextEntry::make('duration')
                                                    ->label('المدة')
                                                    ->state(fn ($record) => $record->start_date->diffInDays($record->end_date) . ' يوم'),
                                                \Filament\Infolists\Components\TextEntry::make('remaining_balance')
                                                    ->label('المتبقي')
                                                    ->money('EGP')
                                                    ->badge()
                                                    ->color(fn ($state) => $state == 0 ? 'success' : 'warning'),
                                            ]),
                                    ]),
                            ]),
                    ])
                    ->modalWidth('7xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق'),
                    
                ActionsAction::make('renew')
                    ->label('تجديد الاشتراك')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->visible(fn ($record) => $record->subscriptions->first() !== null)
                    ->schema([
                        \Filament\Forms\Components\Select::make('membership_id')
                            ->label('الباقة')
                            ->options(\App\Models\Membership::where('is_active', true)->pluck('name', 'id'))
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function (callable $set, $state) {
                                $membership = \App\Models\Membership::find($state);
                                if ($membership) {
                                    $set('price', $membership->price);
                                    $set('duration', $membership->duration_months);
                                }
                            }),
                            
                        \Filament\Forms\Components\Select::make('duration')
                            ->label('مدة التجديد (بالأشهر)')
                            ->options([
                                1 => 'شهر واحد',
                                2 => 'شهرين',
                                3 => '3 شهور',
                                6 => '6 شهور',
                                12 => 'سنة',
                            ])
                            ->default(1)
                            ->required(),
                            
                        \Filament\Forms\Components\TextInput::make('price')
                            ->label('السعر')
                            ->numeric()
                            ->prefix('ج.م')
                            ->required(),
                            
                        \Filament\Forms\Components\TextInput::make('discount')
                            ->label('الخصم')
                            ->numeric()
                            ->prefix('ج.م')
                            ->default(0),
                    ])
                    ->action(function ($record, array $data) {
                        $lastSubscription = $record->subscriptions()->latest('end_date')->first();
                        $startDate = $lastSubscription ? $lastSubscription->end_date->addDay() : now();
                        
                        // Create new subscription
                        \App\Models\Subscription::create([
                            'member_id' => $record->id,
                            'membership_id' => $data['membership_id'],
                            'start_date' => $startDate,
                            'end_date' => $startDate->copy()->addMonths($data['duration']),
                            'price' => $data['price'],
                            'discount' => $data['discount'] ?? 0,
                            'status' => 'active',
                        ]);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('تم تجديد الاشتراك بنجاح')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation()
                    ->modalHeading('تجديد الاشتراك')
                    ->modalDescription(fn ($record) => 'تجديد اشتراك العضو: ' . $record->name)
                    ->modalSubmitActionLabel('تجديد'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف المحدد')
                        ->modalHeading('حذف الأعضاء المحددين')
                        ->modalDescription('هل أنت متأكد من حذف الأعضاء المحددين وجميع اشتراكاتهم؟')
                        ->modalSubmitActionLabel('حذف'),
                        
                    BulkAction::make('update_status')
                        ->label('تحديث الحالة')
                        ->icon('heroicon-o-arrow-path')
                        ->color('warning')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                foreach ($record->subscriptions as $subscription) {
                                    $subscription->updateStatus();
                                    $subscription->save();
                                }
                            }
                            
                            \Filament\Notifications\Notification::make()
                                ->title('تم تحديث حالة الاشتراكات بنجاح')
                                ->success()
                                ->send();
                        })
                        ->requiresConfirmation()
                        ->modalHeading('تحديث حالة الاشتراكات')
                        ->modalDescription('سيتم تحديث حالة جميع اشتراكات الأعضاء المحددين')
                        ->modalSubmitActionLabel('تحديث'),
                        
                    BulkAction::make('bulk_renew')
                        ->label('تجديد الاشتراكات')
                        ->icon('heroicon-o-arrow-path')
                        ->color('success')
                        ->schema([
                            \Filament\Forms\Components\Select::make('membership_id')
                                ->label('الباقة')
                                ->options(\App\Models\Membership::where('is_active', true)->pluck('name', 'id'))
                                ->required(),
                                
                            \Filament\Forms\Components\Select::make('duration')
                                ->label('مدة التجديد')
                                ->options([
                                    1 => 'شهر واحد',
                                    2 => 'شهرين',
                                    3 => '3 شهور',
                                    6 => '6 شهور',
                                    12 => 'سنة',
                                ])
                                ->default(1)
                                ->required(),
                                
                            \Filament\Forms\Components\TextInput::make('price')
                                ->label('السعر')
                                ->numeric()
                                ->prefix('ج.م')
                                ->required(),
                                
                            \Filament\Forms\Components\TextInput::make('discount')
                                ->label('الخصم')
                                ->numeric()
                                ->prefix('ج.م')
                                ->default(0),
                        ])
                        ->action(function ($records, array $data) {
                            $count = 0;
                            foreach ($records as $record) {
                                $lastSubscription = $record->subscriptions()->latest('end_date')->first();
                                $startDate = $lastSubscription ? $lastSubscription->end_date->addDay() : now();
                                
                                \App\Models\Subscription::create([
                                    'member_id' => $record->id,
                                    'membership_id' => $data['membership_id'],
                                    'start_date' => $startDate,
                                    'end_date' => $startDate->copy()->addMonths($data['duration']),
                                    'price' => $data['price'],
                                    'discount' => $data['discount'] ?? 0,
                                    'status' => 'active',
                                ]);
                                $count++;
                            }
                            
                            \Filament\Notifications\Notification::make()
                                ->title("تم تجديد {$count} اشتراك بنجاح")
                                ->success()
                                ->send();
                        })
                        ->requiresConfirmation()
                        ->modalHeading('تجديد اشتراكات متعددة')
                        ->modalDescription('سيتم تجديد اشتراكات جميع الأعضاء المحددين')
                        ->modalSubmitActionLabel('تجديد'),
                ]),
            ])
            ->defaultSort('name', 'asc');
    }
}
