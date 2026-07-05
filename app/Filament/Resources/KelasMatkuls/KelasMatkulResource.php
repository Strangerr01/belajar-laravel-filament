<?php

namespace App\Filament\Resources\KelasMatkuls;

use App\Filament\Resources\KelasMatkuls\Pages\CreateKelasMatkul;
use App\Filament\Resources\KelasMatkuls\Pages\EditKelasMatkul;
use App\Filament\Resources\KelasMatkuls\Pages\ListKelasMatkuls;
use App\Filament\Resources\KelasMatkuls\Schemas\KelasMatkulForm;
use App\Filament\Resources\KelasMatkuls\Tables\KelasMatkulsTable;
use App\Models\KelasMatkul;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KelasMatkulResource extends Resource
{
    protected static ?string $model = KelasMatkul::class;

    protected static string|BackedEnum|null $navigationIcon =
    'heroicon-o-building-library';

    public static function form(Schema $schema): Schema
    {
        return KelasMatkulForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KelasMatkulsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKelasMatkuls::route('/'),
            'create' => CreateKelasMatkul::route('/create'),
            'edit' => EditKelasMatkul::route('/{record}/edit'),
        ];
    }
}
