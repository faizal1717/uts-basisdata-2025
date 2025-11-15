<?php

namespace App\Filament\Admin\Resources\Dokters;

use App\Filament\Admin\Resources\Dokters\Pages\CreateDokter;
use App\Filament\Admin\Resources\Dokters\Pages\EditDokter;
use App\Filament\Admin\Resources\Dokters\Pages\ListDokters;
use App\Filament\Admin\Resources\Dokters\Pages\ViewDokter;
use App\Filament\Admin\Resources\Dokters\Schemas\DokterForm;
use App\Filament\Admin\Resources\Dokters\Schemas\DokterInfolist;
use App\Filament\Admin\Resources\Dokters\Tables\DoktersTable;
use App\Models\Dokter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DokterResource extends Resource
{
    protected static ?string $model = Dokter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DokterForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DokterInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DoktersTable::configure($table);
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
            'index' => ListDokters::route('/'),
            'create' => CreateDokter::route('/create'),
            'view' => ViewDokter::route('/{record}'),
            'edit' => EditDokter::route('/{record}/edit'),
        ];
    }
}
