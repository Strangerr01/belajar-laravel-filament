<?php

namespace App\Filament\Resources\Matkuls\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MatkulForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_matkul'),
                TextInput::make('nama_matkul'),
                TextInput::make('sks')->numeric(),
            ]);
    }
}
