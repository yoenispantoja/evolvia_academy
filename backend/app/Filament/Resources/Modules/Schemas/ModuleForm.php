<?php

namespace App\Filament\Resources\Modules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ModuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Module details')->description('Set the learning sequence and completion requirements.')->icon('heroicon-o-squares-2x2')->columnSpanFull()->columns(2)->schema([
                    Select::make('course_id')
                        ->relationship('course', 'name', fn ($query) => $query->whereHas('programVersion', fn ($version) => $version->whereNull('published_at')))->searchable()->preload()
                        ->required(),
                    TextInput::make('name')
                        ->required(),
                    TextInput::make('position')
                        ->required()
                        ->numeric()->minValue(0)
                        ->default(0),
                    Toggle::make('required')
                        ->required(),
                ]),
            ]);
    }
}
