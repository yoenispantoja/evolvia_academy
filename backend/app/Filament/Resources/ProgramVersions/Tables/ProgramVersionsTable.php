<?php

namespace App\Filament\Resources\ProgramVersions\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProgramVersionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')->paginated([10, 25, 50])->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('name')->label('Program edition')->description(fn ($record) => $record->trainingProgram?->name)->icon('heroicon-o-rectangle-stack')->weight('semibold')->searchable()->wrap(),
                TextColumn::make('version')->formatStateUsing(fn ($state) => 'v'.$state)->badge()->color('primary')->sortable(),
                TextColumn::make('published_at')->label('Publication')->getStateUsing(fn ($record) => $record->published_at ? 'Published' : 'Draft')->badge()->icon(fn ($state) => $state === 'Published' ? 'heroicon-o-lock-closed' : 'heroicon-o-pencil')->color(fn ($state) => $state === 'Published' ? 'success' : 'warning'),
                TextColumn::make('estimated_minutes')->label('Duration')->suffix(' min')->icon('heroicon-o-clock')->sortable(),
                TextColumn::make('courses_count')->counts('courses')->label('Courses'),
                TextColumn::make('updated_at')->label('Updated')->since()->sortable(),
            ])->filters([TernaryFilter::make('published_at')->label('Published')->nullable()])->recordActions([EditAction::make()->button()->outlined()])
            ->emptyStateIcon('heroicon-o-folder-open')->emptyStateHeading('No records yet')->emptyStateDescription('Create your first record or adjust the current filters.');
    }
}
