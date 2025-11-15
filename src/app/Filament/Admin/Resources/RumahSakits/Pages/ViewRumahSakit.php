<?php

namespace App\Filament\Admin\Resources\RumahSakits\Pages;

use App\Filament\Admin\Resources\RumahSakits\RumahSakitResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRumahSakit extends ViewRecord
{
    protected static string $resource = RumahSakitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
