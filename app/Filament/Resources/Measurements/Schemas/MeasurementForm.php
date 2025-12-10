<?php

namespace App\Filament\Resources\Measurements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MeasurementForm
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
                    
                TextInput::make('weight')
                    ->label('الوزن (كجم)')
                    ->numeric()
                    ->minValue(30)
                    ->maxValue(300)
                    ->step(0.1),
                    
                TextInput::make('height')
                    ->label('الطول (سم)')
                    ->numeric()
                    ->minValue(100)
                    ->maxValue(250)
                    ->step(0.1),
                    
                TextInput::make('bmi')
                    ->label('مؤشر كتلة الجسم')
                    ->numeric()
                    ->step(0.1)
                    ->disabled()
                    ->dehydrated(false),
                    
                TextInput::make('body_fat_percentage')
                    ->label('نسبة الدهون (%)')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->step(0.1),
                    
                TextInput::make('muscle_mass')
                    ->label('الكتلة العضلية (كجم)')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.1),
                    
                DatePicker::make('measured_at')
                    ->label('تاريخ القياس')
                    ->required()
                    ->default(now()),
                    
                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
