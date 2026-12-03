<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Course details')->description('Place this course within an editable program edition.')->icon('heroicon-o-book-open')->columnSpanFull()->columns(2)->schema([
                    Select::make('program_version_id')
                        ->relationship('programVersion', 'name', fn ($query) => $query->whereNull('published_at'))->searchable()->preload()
                        ->required(),
                    TextInput::make('name')
                        ->required(),
                    Textarea::make('description')
                        ->default(null)
                        ->columnSpanFull(),
                    TextInput::make('position')
                        ->required()
                        ->numeric()->minValue(0)
                        ->default(0),
                ]),
            ]);
    }
}
