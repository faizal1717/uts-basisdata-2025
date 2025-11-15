<?php

namespace App\Filament\Admin\Resources\JadwalPrakters\Pages;

use App\Filament\Admin\Resources\JadwalPrakters\JadwalPrakterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJadwalPrakters extends ListRecords
{
    protected static string $resource = JadwalPrakterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
