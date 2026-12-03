<?php

namespace App\Filament\Resources\ProgramVersions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgramVersionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Curriculum edition')->description('Build a draft edition. Published editions preserve academic history.')->icon('heroicon-o-rectangle-stack')->columnSpanFull()->columns(2)->schema([
                    Select::make('training_program_id')
                        ->relationship('trainingProgram', 'name')
                        ->required(),
                    TextInput::make('version')
                        ->required()
                        ->numeric()->minValue(1),
                    TextInput::make('name')
                        ->required(),
                    Textarea::make('description')
                        ->required()
                        ->columnSpanFull(),
                    TextInput::make('estimated_minutes')
                        ->required()
                        ->numeric()->minValue(1)
                        ->default(0),
                    TagsInput::make('objectives')
                        ->default(null)
                        ->columnSpanFull(),
                    KeyValue::make('certification_requirements')
                        ->default(null)
                        ->columnSpanFull(),
                    DateTimePicker::make('published_at'),
                ]),
            ]);
    }
}
