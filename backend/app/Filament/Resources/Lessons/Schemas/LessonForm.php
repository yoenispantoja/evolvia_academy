<?php

namespace App\Filament\Resources\Lessons\Schemas;

use App\Models\ProgramVersion;
use App\Services\CreateProgramDraft;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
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
                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->name.' — '.$record->course->programVersion->name.' v'.$record->course->programVersion->version.' / '.$record->course->name)
                        ->helperText('Only draft modules can receive new lessons. No options? Create an editable copy of a published program using the button beside this field.')
                        ->noSearchResultsMessage('No editable modules found. Create a draft copy first.')
                        ->suffixAction(Action::make('createProgramDraft')->label('Create editable program copy')->icon('heroicon-o-document-duplicate')
                            ->visible(fn () => auth()->user()->can('create', ProgramVersion::class))
                            ->modalHeading('Create an editable program copy')
                            ->modalDescription('Copies the published courses, modules and lessons into a new draft version. Existing students, assignments and progress remain on the published version.')
                            ->modalSubmitActionLabel('Create draft copy')
                            ->schema([Select::make('source_version')->label('Published program')->options(fn () => ProgramVersion::whereNotNull('published_at')->get()->mapWithKeys(fn ($version) => [$version->id => $version->name.' — v'.$version->version]))->searchable()->required()])
                            ->action(function (array $data, Set $set): void {
                                $draft = app(CreateProgramDraft::class)->from(ProgramVersion::findOrFail($data['source_version']));
                                $set('module_id', $draft->courses->flatMap->modules->first()?->id);
                                Notification::make()->success()->title('Draft v'.$draft->version.' created')->body('Choose the module for your new lesson. The published version is unchanged.')->send();
                            }))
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
