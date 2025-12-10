<?php

namespace App\Filament\Resources\Measurements\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MeasurementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.name')
                    ->label('العضو')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('weight')
                    ->label('الوزن')
                    ->numeric(decimalPlaces: 1)
                    ->sortable()
                    ->suffix(' كجم'),
                    
                TextColumn::make('height')
                    ->label('الطول')
                    ->numeric(decimalPlaces: 1)
                    ->sortable()
                    ->suffix(' سم'),
                    
                TextColumn::make('bmi')
                    ->label('مؤشر كتلة الجسم')
                    ->numeric(decimalPlaces: 1)
                    ->sortable(),
                    
                TextColumn::make('body_fat_percentage')
                    ->label('نسبة الدهون')
                    ->numeric(decimalPlaces: 1)
                    ->sortable()
                    ->suffix('%')
                    ->toggleable(),
                    
                TextColumn::make('muscle_mass')
                    ->label('الكتلة العضلية')
                    ->numeric(decimalPlaces: 1)
                    ->sortable()
                    ->suffix(' كجم')
                    ->toggleable(),
                    
                TextColumn::make('measured_at')
                    ->label('تاريخ القياس')
                    ->date('d/m/Y')
                    ->sortable(),
                    
                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('updated_at')
                    ->label('تاريخ التحديث')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->label('تعديل'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف المحدد'),
                ]),
            ]);
    }
}
