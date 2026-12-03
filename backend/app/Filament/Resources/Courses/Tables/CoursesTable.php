<?php

namespace App\Filament\Resources\Courses\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')->paginated([10, 25, 50])->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('name')->label('Course')->icon('heroicon-o-book-open')->weight('semibold')->searchable(),
                TextColumn::make('programVersion.name')->label('Program')->description(fn ($record) => 'Version '.$record->programVersion?->version)->searchable()->wrap(),
                TextColumn::make('modules_count')->counts('modules')->label('Modules'),
                TextColumn::make('position')->label('Order')->sortable(),
                TextColumn::make('updated_at')->label('Updated')->since()->sortable(),
            ])->recordActions([EditAction::make()->button()->outlined()])
            ->emptyStateIcon('heroicon-o-folder-open')->emptyStateHeading('No records yet')->emptyStateDescription('Create your first record or adjust the current filters.');
    }
}
