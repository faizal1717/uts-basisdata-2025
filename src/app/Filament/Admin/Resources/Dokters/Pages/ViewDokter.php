<?php

namespace App\Filament\Admin\Resources\Dokters\Pages;

use App\Filament\Admin\Resources\Dokters\DokterResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDokter extends ViewRecord
{
    protected static string $resource = DokterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
