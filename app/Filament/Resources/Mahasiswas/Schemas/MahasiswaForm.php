<?php

namespace App\Filament\Resources\Mahasiswas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MahasiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nim')->required()->unique(),
                TextInput::make('nama')->required(),
                TextInput::make('prodi')->required(),
            ]);
    }
}
