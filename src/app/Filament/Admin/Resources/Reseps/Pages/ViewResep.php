<?php

namespace App\Filament\Admin\Resources\Reseps\Pages;

use App\Filament\Admin\Resources\Reseps\ResepResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewResep extends ViewRecord
{
    protected static string $resource = ResepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
