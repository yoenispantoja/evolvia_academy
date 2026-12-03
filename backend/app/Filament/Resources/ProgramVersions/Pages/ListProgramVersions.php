<?php

namespace App\Filament\Resources\ProgramVersions\Pages;

use App\Filament\Resources\ProgramVersions\ProgramVersionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgramVersions extends ListRecords
{
    protected static string $resource = ProgramVersionResource::class;

    public function getSubheading(): ?string
    {
        return 'Manage curriculum editions and preserve learning history.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->icon('heroicon-o-plus')->label('New program version'),
        ];
    }
}
