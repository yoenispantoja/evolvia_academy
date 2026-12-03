<?php

namespace App\Filament\Resources\Lessons\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LessonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lesson content')->description('Create a focused lesson within an editable module.')->icon('heroicon-o-document-text')->columnSpanFull()->columns(2)->schema([
                    Select::make('module_id')
                        ->relationship('module', 'name', fn ($query) => $query->whereHas('course.programVersion', fn ($version) => $version->whereNull('published_at')))->searchable()->preload()
                        ->required(),
                    TextInput::make('name')
                        ->required(),
                    Select::make('type')->options(['html' => 'Text lesson', 'video' => 'Video', 'pdf' => 'PDF document'])
                        ->required()
                        ->default('html'),
                    Select::make('material_id')->relationship('material', 'name')->searchable()->preload()->helperText('Upload files in Material library first. Video and PDF lessons require a matching material.'),
                    TextInput::make('minimum_video_percent')->label('Video completion (%)')->numeric()->minValue(1)->maxValue(100)->default(95)->required(),
                    TextInput::make('minimum_reading_seconds')->label('Minimum document reading time (seconds)')->numeric()->minValue(1)->default(30)->required(),
                    TextInput::make('minimum_scroll_percent')->label('Required document scroll (%)')->numeric()->minValue(0)->maxValue(100)->default(90)->required(),
                    Textarea::make('content')
                        ->default(null)
                        ->columnSpanFull(),
                    TextInput::make('position')
                        ->required()
                        ->numeric()->minValue(0)
                        ->default(0),
                    TextInput::make('estimated_minutes')
                        ->required()
                        ->numeric()->minValue(0)
                        ->default(0),
                    Toggle::make('required')
                        ->required(),
                ]),
            ]);
    }
}
