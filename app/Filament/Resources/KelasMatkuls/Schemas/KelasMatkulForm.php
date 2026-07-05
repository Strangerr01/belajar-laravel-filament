<?php

namespace App\Filament\Resources\KelasMatkuls\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KelasMatkulForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('dosen_id')->relationship('dosen', 'nama')->required(),
                Select::make('matkul_id')->relationship('matkul', 'nama_matkul')->required(),
                TextInput::make('kelas')->required(),
            ]);
    }
}
