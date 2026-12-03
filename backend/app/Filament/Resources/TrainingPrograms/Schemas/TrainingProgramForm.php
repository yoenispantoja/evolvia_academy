<?php

namespace App\Filament\Resources\TrainingPrograms\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TrainingProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Program details')->description('Define the program identity and catalog visibility.')->icon('heroicon-o-academic-cap')->columnSpanFull()->columns(2)->schema([
                    TextInput::make('name')
                        ->required(),
                    TextInput::make('slug')
                        ->unique(ignoreRecord: true)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                        ->required(),
                    Textarea::make('description')
                        ->required()
                        ->columnSpanFull(),
                    Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])
                        ->required()
                        ->default('draft'),
                    Toggle::make('is_demo')
                        ->required(),
                ]),
            ]);
    }
}
