<?php

namespace App\Filament\Admin\Resources\Polikliniks;

use App\Filament\Admin\Resources\Polikliniks\Pages\CreatePoliklinik;
use App\Filament\Admin\Resources\Polikliniks\Pages\EditPoliklinik;
use App\Filament\Admin\Resources\Polikliniks\Pages\ListPolikliniks;
use App\Filament\Admin\Resources\Polikliniks\Pages\ViewPoliklinik;
use App\Filament\Admin\Resources\Polikliniks\Schemas\PoliklinikForm;
use App\Filament\Admin\Resources\Polikliniks\Schemas\PoliklinikInfolist;
use App\Filament\Admin\Resources\Polikliniks\Tables\PolikliniksTable;
use App\Models\Poliklinik;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoliklinikResource extends Resource
{
    protected static ?string $model = Poliklinik::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoliklinikForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PoliklinikInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PolikliniksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPolikliniks::route('/'),
            'create' => CreatePoliklinik::route('/create'),
            'view' => ViewPoliklinik::route('/{record}'),
            'edit' => EditPoliklinik::route('/{record}/edit'),
        ];
    }
}
