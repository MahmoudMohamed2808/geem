<?php

namespace App\Filament\Resources\Memberships\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class MembershipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('اسم الباقة')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('مثال: اشتراك شهري، اشتراك ربع سنوي')
                    ->columnSpan(2),
                    
                Textarea::make('description')
                    ->label('وصف الباقة')
                    ->rows(3)
                    ->placeholder('وصف مختصر عن الباقة ومميزاتها...')
                    ->columnSpan(2),
                    
                TextInput::make('price')
                    ->label('السعر')
                    ->required()
                    ->numeric()
                    ->prefix('ج.م')
                    ->minValue(0)
                    ->helperText('سعر الباقة الأساسي'),
                    
                Select::make('membership_type')
                    ->label('نوع الباقة')
                    ->options([
                        'monthly' => 'شهري',
                        'quarterly' => 'ربع سنوي',
                        'semi_annual' => 'نصف سنوي',
                        'yearly' => 'سنوي',
                    ])
                    ->required()
                    ->default('monthly')
                    ->reactive()
                    ->afterStateUpdated(function (callable $set, $state) {
                        $durations = [
                            'monthly' => 1,
                            'quarterly' => 3,
                            'semi_annual' => 6,
                            'yearly' => 12,
                        ];
                        $set('duration_months', $durations[$state] ?? 1);
                    }),
                    
                TextInput::make('duration_months')
                    ->label('المدة (بالأشهر)')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->helperText('عدد الأشهر التي تغطيها الباقة'),
                    
                Toggle::make('is_active')
                    ->label('الباقة متاحة للاشتراك')
                    ->default(true)
                    ->helperText('هل يمكن للأعضاء الاشتراك في هذه الباقة؟'),
                    
                Repeater::make('features')
                    ->label('مميزات الباقة')
                    ->schema([
                        TextInput::make('feature')
                            ->label('ميزة')
                            ->required()
                            ->placeholder('مثال: دخول غير محدود، تدريب شخصي مرتين أسبوعياً'),
                    ])
                    ->columnSpan(2)
                    ->defaultItems(0)
                    ->addActionLabel('إضافة ميزة')
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['feature'] ?? null),
            ]);
    }
}
