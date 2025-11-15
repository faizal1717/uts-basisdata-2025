<?php

namespace App\Filament\Admin\Resources\JadwalPrakters\Pages;

use App\Filament\Admin\Resources\JadwalPrakters\JadwalPrakterResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewJadwalPrakter extends ViewRecord
{
    protected static string $resource = JadwalPrakterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
