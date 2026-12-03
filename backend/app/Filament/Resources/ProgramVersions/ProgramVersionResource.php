<?php

namespace App\Filament\Resources\ProgramVersions;

use App\Filament\Resources\ProgramVersions\Pages\CreateProgramVersion;
use App\Filament\Resources\ProgramVersions\Pages\EditProgramVersion;
use App\Filament\Resources\ProgramVersions\Pages\ListProgramVersions;
use App\Filament\Resources\ProgramVersions\Schemas\ProgramVersionForm;
use App\Filament\Resources\ProgramVersions\Tables\ProgramVersionsTable;
use App\Models\ProgramVersion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProgramVersionResource extends Resource
{
    protected static ?string $model = ProgramVersion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Learning design';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Program versions';

    public static function form(Schema $schema): Schema
    {
        return ProgramVersionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgramVersionsTable::configure($table);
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
            'index' => ListProgramVersions::route('/'),
            'create' => CreateProgramVersion::route('/create'),
            'edit' => EditProgramVersion::route('/{record}/edit'),
        ];
    }
}
