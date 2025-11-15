<?php

namespace App\Filament\Admin\Resources\RumahSakits\Pages;

use App\Filament\Admin\Resources\RumahSakits\RumahSakitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRumahSakits extends ListRecords
{
    protected static string $resource = RumahSakitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
