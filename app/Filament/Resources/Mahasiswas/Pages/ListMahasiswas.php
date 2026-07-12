<?php

namespace App\Filament\Resources\Mahasiswas\Pages;

use App\Filament\Resources\Mahasiswas\MahasiswaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;

class ListMahasiswas extends ListRecords
{
    protected static string $resource = MahasiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

            Action::make('Export Excel')
                ->url('/report/mahasiswa/excel')
                ->openUrlInNewTab(),
            Action::make('Export PDF')
                ->url('/report/mahasiswa/pdf')
                ->openUrlInNewTab(),
        ];
    }


}
