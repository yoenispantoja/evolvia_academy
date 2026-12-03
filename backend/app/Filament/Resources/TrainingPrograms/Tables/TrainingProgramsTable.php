<?php

namespace App\Filament\Resources\TrainingPrograms\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TrainingProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')->paginated([10, 25, 50])->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('name')->label('Training program')->description(fn ($record) => str($record->description)->limit(85))->icon('heroicon-o-academic-cap')->weight('semibold')->searchable()->wrap(),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => ucfirst($state))->color(fn ($state) => match ($state) {
                    'published' => 'success','draft' => 'warning',default => 'gray'
                })->sortable(),
                TextColumn::make('versions_count')->label('Versions')->counts('versions'),
                TextColumn::make('is_demo')->label('Content')->getStateUsing(fn ($record) => $record->is_demo ? 'Demonstration' : 'Standard')->badge()->color(fn ($state) => $state === 'Demonstration' ? 'warning' : 'gray'),
                TextColumn::make('updated_at')->label('Updated')->since()->dateTimeTooltip()->sortable(),
            ])->filters([SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']), TernaryFilter::make('is_demo')->label('Demonstration content')])
            ->recordActions([EditAction::make()->label('Manage')->button()->outlined()])
            ->emptyStateIcon('heroicon-o-folder-open')->emptyStateHeading('No records yet')->emptyStateDescription('Create your first record or adjust the current filters.');
    }
}
