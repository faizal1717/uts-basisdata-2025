<?php

namespace App\Filament\Admin\Resources\RumahSakits\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RumahSakitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                TextInput::make('alamat')
                    ->required(),
                TextInput::make('no_telp')
                    ->tel()
                    ->required(),
            ]);
    }
}
