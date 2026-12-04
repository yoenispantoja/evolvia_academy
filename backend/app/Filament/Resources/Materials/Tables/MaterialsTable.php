<?php

namespace App\Filament\Resources\Materials\Tables;

use App\Models\Material;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table->recordActionsColumnLabel('Actions')->columns([TextColumn::make('name')->searchable()->weight('semibold')->icon('heroicon-o-film'), TextColumn::make('kind')->badge()->color(fn ($state) => $state === 'video' ? 'primary' : 'info'), TextColumn::make('duration_seconds')->label('Duration')->formatStateUsing(fn ($state) => gmdate('i:s', (int) $state))->placeholder('Document'), TextColumn::make('size_bytes')->label('Size')->formatStateUsing(fn ($state) => round($state / 1048576, 1).' MB'), TextColumn::make('lessons_count')->counts('lessons')->label('Used in lessons')->badge(), TextColumn::make('created_at')->dateTime()->sortable()])->filters([SelectFilter::make('kind')->options(['video' => 'Video', 'pdf' => 'PDF'])])->recordActions([
            Action::make('preview')->label('Preview')->icon('heroicon-o-eye')
                ->authorize('view')
                ->modalHeading(fn (Material $record) => $record->name)
                ->modalWidth('7xl')->modalSubmitAction(false)->modalCancelActionLabel('Close preview')
                ->modalContent(function (Material $record) {
                    Gate::authorize('view', $record);

                    return view('filament.material-preview', ['material' => $record]);
                }),
        ])->defaultSort('created_at', 'desc');
    }
}
