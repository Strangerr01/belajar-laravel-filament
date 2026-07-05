<?php

namespace App\Filament\Resources\KelasMatkuls\Pages;

use App\Filament\Resources\KelasMatkuls\KelasMatkulResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKelasMatkuls extends ListRecords
{
    protected static string $resource = KelasMatkulResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
