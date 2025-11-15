<?php

namespace App\Filament\Admin\Resources\Pasiens;

use App\Filament\Admin\Resources\Pasiens\Pages\CreatePasien;
use App\Filament\Admin\Resources\Pasiens\Pages\EditPasien;
use App\Filament\Admin\Resources\Pasiens\Pages\ListPasiens;
use App\Filament\Admin\Resources\Pasiens\Pages\ViewPasien;
use App\Filament\Admin\Resources\Pasiens\Schemas\PasienForm;
use App\Filament\Admin\Resources\Pasiens\Schemas\PasienInfolist;
use App\Filament\Admin\Resources\Pasiens\Tables\PasiensTable;
use App\Models\Pasien;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PasienResource extends Resource
{
    protected static ?string $model = Pasien::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PasienForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PasienInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PasiensTable::configure($table);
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
            'index' => ListPasiens::route('/'),
            'create' => CreatePasien::route('/create'),
            'view' => ViewPasien::route('/{record}'),
            'edit' => EditPasien::route('/{record}/edit'),
        ];
    }
}
