<?php

namespace App\Filament\Resources\Lessons\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class LessonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')->paginated([10, 25, 50])->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('name')->label('Lesson')->icon('heroicon-o-document-text')->weight('semibold')->searchable()->wrap(),
                TextColumn::make('module.name')->label('Module')->searchable()->wrap(),
                TextColumn::make('type')->label('Format')->badge()->formatStateUsing(fn ($state) => $state === 'html' ? 'Text lesson' : ucfirst($state))->color('primary'),
                TextColumn::make('estimated_minutes')->label('Duration')->suffix(' min')->icon('heroicon-o-clock')->sortable(),
                TextColumn::make('required')->getStateUsing(fn ($record) => $record->required ? 'Required' : 'Optional')->badge()->color(fn ($state) => $state === 'Required' ? 'info' : 'gray'),
                TextColumn::make('position')->label('Order')->sortable(),
            ])->filters([TernaryFilter::make('required')])->recordActions([EditAction::make()->button()->outlined()])
            ->emptyStateIcon('heroicon-o-folder-open')->emptyStateHeading('No records yet')->emptyStateDescription('Create your first record or adjust the current filters.');
    }
}
