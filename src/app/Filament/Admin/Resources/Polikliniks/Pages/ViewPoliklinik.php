<?php

namespace App\Filament\Admin\Resources\Polikliniks\Pages;

use App\Filament\Admin\Resources\Polikliniks\PoliklinikResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPoliklinik extends ViewRecord
{
    protected static string $resource = PoliklinikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
