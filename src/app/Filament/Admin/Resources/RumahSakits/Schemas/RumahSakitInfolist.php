<?php

namespace App\Filament\Admin\Resources\RumahSakits\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RumahSakitInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama'),
                TextEntry::make('alamat'),
                TextEntry::make('no_telp'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
