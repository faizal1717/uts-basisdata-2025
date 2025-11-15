<?php

namespace App\Filament\Admin\Resources\Polikliniks\Pages;

use App\Filament\Admin\Resources\Polikliniks\PoliklinikResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPolikliniks extends ListRecords
{
    protected static string $resource = PoliklinikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
