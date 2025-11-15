<?php

namespace App\Filament\Admin\Resources\RumahSakits\Pages;

use App\Filament\Admin\Resources\RumahSakits\RumahSakitResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRumahSakit extends EditRecord
{
    protected static string $resource = RumahSakitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
