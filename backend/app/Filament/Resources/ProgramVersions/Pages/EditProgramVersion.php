<?php

namespace App\Filament\Resources\ProgramVersions\Pages;

use App\Filament\Resources\ProgramVersions\ProgramVersionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProgramVersion extends EditRecord
{
    protected static string $resource = ProgramVersionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
