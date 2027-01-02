<?php

namespace App\Filament\Resources\Properties\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PropertyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('المالك / المستخدم')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('title')
                    ->label('عنوان العقار')
                    ->required()
                    ->maxLength(255),

                TextInput::make('address')
                    ->label('العنوان التفصيلي')
                    ->required()
                    ->maxLength(255),

                TextInput::make('price')
                    ->label('السعر')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01)
                    ->required(),

                Select::make('type')
                    ->label('نوع العقار')
                    ->options([
                        'house' => 'منزل (House)',
                        'shop' => 'محل (Shop)',
                        'land' => 'أرض (Land)',
                    ])
                    ->default('house')
                    ->required(),

                Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'availabel' => 'متاح (Available)',
                        'under_rent' => 'قيد الإيجار (Under Rent)',
                        'sold' => 'مباع (Sold)',
                    ])
                    ->default('availabel')
                    ->required(),

                Textarea::make('description')
                    ->label('الوصف')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}