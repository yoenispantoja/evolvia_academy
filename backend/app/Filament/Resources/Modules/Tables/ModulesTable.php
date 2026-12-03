<?php

namespace App\Filament\Resources\Modules\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ModulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')->paginated([10, 25, 50])->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('name')->label('Module')->icon('heroicon-o-squares-2x2')->weight('semibold')->searchable(),
                TextColumn::make('course.name')->label('Course')->searchable()->wrap(),
                TextColumn::make('lessons_count')->counts('lessons')->label('Lessons'),
                TextColumn::make('required')->getStateUsing(fn ($record) => $record->required ? 'Required' : 'Optional')->badge()->color(fn ($state) => $state === 'Required' ? 'info' : 'gray'),
                TextColumn::make('position')->label('Order')->sortable(),
            ])->filters([TernaryFilter::make('required')])->recordActions([EditAction::make()->button()->outlined()])
            ->emptyStateIcon('heroicon-o-folder-open')->emptyStateHeading('No records yet')->emptyStateDescription('Create your first record or adjust the current filters.');
    }
}
