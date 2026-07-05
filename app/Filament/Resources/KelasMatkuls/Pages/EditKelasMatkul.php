<?php

namespace App\Filament\Resources\KelasMatkuls\Pages;

use App\Filament\Resources\KelasMatkuls\KelasMatkulResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKelasMatkul extends EditRecord
{
    protected static string $resource = KelasMatkulResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
