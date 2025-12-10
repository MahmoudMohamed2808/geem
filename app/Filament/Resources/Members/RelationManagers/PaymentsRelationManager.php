<?php

namespace App\Filament\Resources\Members\RelationManagers;

use App\Filament\Resources\Payments\PaymentResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup as ActionsBulkActionGroup;
use Filament\Actions\CreateAction as ActionsCreateAction;
use Filament\Actions\DeleteAction as ActionsDeleteAction;
use Filament\Actions\DeleteBulkAction as ActionsDeleteBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $relatedResource = PaymentResource::class;

    public bool $showHistory = false;

    public function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('membership_id')
                    ->label('الباقة')
                    ->relationship('membership', 'name')
                    ->options(\App\Models\Membership::all()->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->required()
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
                    ->columnSpan(2),

                \Filament\Forms\Components\TextInput::make('amount')
                    ->label('المبلغ')
                    ->required()
                    ->numeric()
                    ->prefix('ج.م')
                    ->columnSpan(1),

                \Filament\Forms\Components\DatePicker::make('subscription_start_date')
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

                \Filament\Forms\Components\DatePicker::make('subscription_end_date')
                    ->label('تاريخ انتهاء الاشتراك')
                    ->requiredWith('membership_id')
                    ->columnSpan(1),

                \Filament\Forms\Components\Select::make('payment_method')
                    ->label('طريقة الدفع')
                    ->options(\App\Enums\PaymentMethod::class)
                    ->required()
                    ->default('cash')
                    ->columnSpan(1),

                \Filament\Forms\Components\DatePicker::make('payment_date')
                    ->label('تاريخ الدفع')
                    ->required()
                    ->default(now())
                    ->columnSpan(2),

                \Filament\Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpan(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->modifyQueryUsing(fn ($query) => $this->showHistory ? $query : $query->latest('payment_date')->take(1))
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('membership.name')
                    ->label('الباقة')
                    ->sortable()
                    ->searchable(),

                \Filament\Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->money('EGP')
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('subscription_start_date')
                    ->label('من')
                    ->date('d/m/Y')
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('subscription_end_date')
                    ->label('إلى')
                    ->date('d/m/Y')
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->state(function ($record) {
                        if (!$record->subscription_end_date) return 'غير محدد';
                        $end = \Carbon\Carbon::parse($record->subscription_end_date)->endOfDay();
                        return $end->isPast() ? 'منتهي' : 'نشط';
                    })
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'نشط' => 'success',
                        'منتهي' => 'danger',
                        default => 'gray',
                    }),

                \Filament\Tables\Columns\TextColumn::make('payment_date')
                    ->label('تاريخ الدفع')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('payment_date', 'desc')
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('toggle_history')
                    ->label(fn () => $this->showHistory ? 'إخفاء السجل' : 'عرض السجل الكامل')
                    ->color(fn () => $this->showHistory ? 'gray' : 'info')
                    ->action(function () {
                        $this->showHistory = !$this->showHistory;
                    }),

                ActionsCreateAction::make()
                    ->label('تجديد اشتراك جديد')
                    ->modalHeading('تجديد اشتراك')
                    ->before(function (array $data, $livewire, ActionsCreateAction $action) {
                        $start = \Carbon\Carbon::parse($data['subscription_start_date']);
                        
                        $exists = \App\Models\Payment::where('member_id', $livewire->getOwnerRecord()->id)
                            ->whereYear('subscription_start_date', $start->year)
                            ->whereMonth('subscription_start_date', $start->month)
                            ->exists();
                            
                        if ($exists) {
                            \Filament\Notifications\Notification::make()
                                ->danger()
                                ->title('خطأ في التجديد')
                                ->body('هذا العضو لديه اشتراك بالفعل يبدأ في هذا الشهر')
                                ->send();
                                
                            $action->halt();
                        }
                    }),
            ])
            ->actions([
                // \Filament\Tables\Actions\EditAction::make(),
                ActionsDeleteAction::make(),
            ])
            ->bulkActions([
                ActionsBulkActionGroup::make([
                    ActionsDeleteBulkAction::make(),
                ]),
            ]);
    }
}
