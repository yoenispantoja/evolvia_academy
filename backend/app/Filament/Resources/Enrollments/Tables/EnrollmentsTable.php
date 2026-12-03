<?php

namespace App\Filament\Resources\Enrollments\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EnrollmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')->paginated([10, 25, 50])->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('user.name')->label('Student')->description(fn ($record) => $record->user?->email)->icon('heroicon-o-user-circle')->weight('semibold')->searchable(),
                TextColumn::make('programVersion.name')->label('Training program')->description(fn ($record) => 'Version '.$record->programVersion?->version)->searchable()->wrap(),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => str($state)->replace('_', ' ')->title())->color(fn ($state) => match ($state) {
                    'completed' => 'success','assigned' => 'primary',default => 'info'
                }),
                TextColumn::make('assignedBy.name')->label('Assigned by')->toggleable(),
                TextColumn::make('created_at')->label('Assigned')->date('M j, Y')->sortable(),
                TextColumn::make('completed_at')->label('Completed')->date('M j, Y')->placeholder('Not completed')->toggleable(),
            ])->filters([SelectFilter::make('status')->options(['assigned' => 'Assigned', 'in_progress' => 'In progress', 'completed' => 'Completed'])])
            ->emptyStateIcon('heroicon-o-folder-open')->emptyStateHeading('No records yet')->emptyStateDescription('Create your first record or adjust the current filters.');
    }
}
