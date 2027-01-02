<?php

namespace App\Filament\Resources\RentalRequests\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class RentalRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('property_id')
                    ->label('العقار')
                    ->relationship('property', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('user_id')
                    ->label('المستخدم / مقدم الطلب')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('status')
                    ->label('حالة الطلب')
                    ->options([
                        'pending' => 'قيد الانتظار (Pending)',
                        'accepted' => 'مقبول (Accepted)',
                        'rejected' => 'مرفوض (Rejected)',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}