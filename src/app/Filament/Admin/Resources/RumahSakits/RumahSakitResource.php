<?php

namespace App\Filament\Admin\Resources\RumahSakits;

use App\Filament\Admin\Resources\RumahSakits\Pages\CreateRumahSakit;
use App\Filament\Admin\Resources\RumahSakits\Pages\EditRumahSakit;
use App\Filament\Admin\Resources\RumahSakits\Pages\ListRumahSakits;
use App\Filament\Admin\Resources\RumahSakits\Pages\ViewRumahSakit;
use App\Filament\Admin\Resources\RumahSakits\Schemas\RumahSakitForm;
use App\Filament\Admin\Resources\RumahSakits\Schemas\RumahSakitInfolist;
use App\Filament\Admin\Resources\RumahSakits\Tables\RumahSakitsTable;
use App\Models\RumahSakit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RumahSakitResource extends Resource
{
    protected static ?string $model = RumahSakit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return RumahSakitForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RumahSakitInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RumahSakitsTable::configure($table);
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
            'index' => ListRumahSakits::route('/'),
            'create' => CreateRumahSakit::route('/create'),
            'view' => ViewRumahSakit::route('/{record}'),
            'edit' => EditRumahSakit::route('/{record}/edit'),
        ];
    }
}
