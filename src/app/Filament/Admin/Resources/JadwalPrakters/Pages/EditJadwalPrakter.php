<?php

namespace App\Filament\Admin\Resources\JadwalPrakters\Pages;

use App\Filament\Admin\Resources\JadwalPrakters\JadwalPrakterResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditJadwalPrakter extends EditRecord
{
    protected static string $resource = JadwalPrakterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
