<?php

namespace App\Filament\Admin\Resources\Pasiens\Pages;

use App\Filament\Admin\Resources\Pasiens\PasienResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPasien extends ViewRecord
{
    protected static string $resource = PasienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
