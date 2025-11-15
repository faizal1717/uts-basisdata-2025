<?php

namespace App\Filament\Admin\Resources\Polikliniks\Pages;

use App\Filament\Admin\Resources\Polikliniks\PoliklinikResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPoliklinik extends EditRecord
{
    protected static string $resource = PoliklinikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
