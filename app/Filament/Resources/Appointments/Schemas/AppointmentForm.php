<?php

namespace App\Filament\Resources\Appointments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AppointmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('member_id')
                    ->label('العضو')
                    ->relationship('member', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                    
                TextInput::make('title')
                    ->label('العنوان')
                    ->required()
                    ->maxLength(255),
                    
                Textarea::make('description')
                    ->label('الوصف')
                    ->rows(3)
                    ->columnSpanFull(),
                    
                DateTimePicker::make('scheduled_at')
                    ->label('موعد الجلسة')
                    ->required()
                    ->default(now()),
                    
                TextInput::make('duration')
                    ->label('المدة (بالدقائق)')
                    ->required()
                    ->numeric()
                    ->default(60)
                    ->minValue(15)
                    ->maxValue(180),
                    
                Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'scheduled' => 'مجدول',
                        'completed' => 'مكتمل',
                        'cancelled' => 'ملغي',
                        'no_show' => 'لم يحضر',
                    ])
                    ->required()
                    ->default('scheduled'),
                    
                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
