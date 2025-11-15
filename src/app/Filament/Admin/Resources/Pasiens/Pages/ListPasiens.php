<?php

namespace App\Filament\Admin\Resources\Pasiens\Pages;

use App\Filament\Admin\Resources\Pasiens\PasienResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPasiens extends ListRecords
{
    protected static string $resource = PasienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
