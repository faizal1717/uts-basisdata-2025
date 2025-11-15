<?php

namespace App\Filament\Admin\Resources\JadwalPrakters;

use App\Filament\Admin\Resources\JadwalPrakters\Pages\CreateJadwalPrakter;
use App\Filament\Admin\Resources\JadwalPrakters\Pages\EditJadwalPrakter;
use App\Filament\Admin\Resources\JadwalPrakters\Pages\ListJadwalPrakters;
use App\Filament\Admin\Resources\JadwalPrakters\Pages\ViewJadwalPrakter;
use App\Filament\Admin\Resources\JadwalPrakters\Schemas\JadwalPrakterForm;
use App\Filament\Admin\Resources\JadwalPrakters\Schemas\JadwalPrakterInfolist;
use App\Filament\Admin\Resources\JadwalPrakters\Tables\JadwalPraktersTable;
use App\Models\JadwalPrakter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JadwalPrakterResource extends Resource
{
    protected static ?string $model = JadwalPrakter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return JadwalPrakterForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return JadwalPrakterInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JadwalPraktersTable::configure($table);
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
            'index' => ListJadwalPrakters::route('/'),
            'create' => CreateJadwalPrakter::route('/create'),
            'view' => ViewJadwalPrakter::route('/{record}'),
            'edit' => EditJadwalPrakter::route('/{record}/edit'),
        ];
    }
}
