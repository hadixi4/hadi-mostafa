<?php

namespace App\Filament\Resources\RentalRequests\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RentalRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('property_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
