<?php

namespace App\Filament\Resources\LessonProgress\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class LessonProgressTable
{
    public static function configure(Table $table): Table
    {
        return $table->modifyQueryUsing(fn ($query) => $query->with(['lesson.material', 'enrollment.user']))->columns([
            TextColumn::make('enrollment.user.name')->label('Student')->searchable()->weight('semibold'), TextColumn::make('lesson.name')->label('Lesson')->searchable()->wrap(),
            TextColumn::make('watched_seconds')->label('Video watched')->formatStateUsing(fn ($state, $record) => $record->lesson->material?->duration_seconds ? round($state / $record->lesson->material->duration_seconds * 100, 1).'% ('.gmdate('i:s', (int) $state).')' : 'Not a video')->badge()->color('primary'),
            TextColumn::make('last_position')->label('Resume at')->formatStateUsing(fn ($state) => gmdate('i:s', (int) $state)), TextColumn::make('active_seconds')->label('Active time')->formatStateUsing(fn ($state) => gmdate('H:i:s', (int) $state)), TextColumn::make('scroll_percent')->label('Document scroll')->suffix('%'),
            TextColumn::make('completed_at')->label('Objective')->getStateUsing(fn ($record) => $record->completed_at ? 'Completed' : 'In progress')->badge()->color(fn ($state) => $state === 'Completed' ? 'success' : 'warning'), TextColumn::make('last_activity_at')->since()->sortable(),
        ])->filters([TernaryFilter::make('completed_at')->label('Objective completed')->nullable()])->defaultSort('last_activity_at', 'desc');
    }
}
