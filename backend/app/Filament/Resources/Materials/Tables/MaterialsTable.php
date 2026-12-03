<?php

namespace App\Filament\Resources\Materials\Tables;

use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([TextColumn::make('name')->searchable()->weight('semibold')->icon('heroicon-o-film'), TextColumn::make('kind')->badge()->color(fn ($state) => $state === 'video' ? 'primary' : 'info'), TextColumn::make('duration_seconds')->label('Duration')->formatStateUsing(fn ($state) => gmdate('i:s', (int) $state))->placeholder('Document'), TextColumn::make('size_bytes')->label('Size')->formatStateUsing(fn ($state) => round($state / 1048576, 1).' MB'), TextColumn::make('lessons_count')->counts('lessons')->label('Used in lessons')->badge(), TextColumn::make('created_at')->dateTime()->sortable()])->filters([SelectFilter::make('kind')->options(['video' => 'Video', 'pdf' => 'PDF'])])->recordActions([Action::make('preview')->label('Preview')->icon('heroicon-o-eye')->url(fn ($record) => '/api/v1/materials/'.$record->id.'/preview')->openUrlInNewTab()])->defaultSort('created_at', 'desc');
    }
}
