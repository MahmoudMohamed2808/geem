<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required()
                    ->maxLength(255),
                    
                TextInput::make('phone')
                    ->label('رقم الهاتف')
                    ->tel()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                    
                // TextInput::make('email')
                //     ->label('البريد الإلكتروني')
                //     ->email()
                //     ->unique(ignoreRecord: true)
                //     ->maxLength(255),
                    
                TextInput::make('age')
                    ->label('العمر')
                    ->numeric()
                    ->minValue(10)
                    ->maxValue(100),
                    
                Select::make('gender')
                    ->label('الجنس')
                    ->options([
                        'male' => 'ذكر',
                        'female' => 'أنثى',
                    ]),
                    
                Textarea::make('address')
                    ->label('العنوان')
                    ->rows(3)
                    ->columnSpanFull(),
                    
                Textarea::make('health_status')
                    ->label('الحالة الصحية')
                    ->rows(3)
                    ->columnSpanFull(),
                    
                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
