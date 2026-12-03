<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Users\UserResource;
use App\Models\Enrollment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Facades\Gate;

class RecentEnrollments extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return (bool) auth()->user()?->can('enrollments.manage');
    }

    public function table(Table $table): Table
    {
        return $table->heading('Recent training assignments')->description('The latest enrollments across your academy.')
            ->query(Enrollment::query()->with(['user', 'programVersion'])->latest())->paginated([5, 10])->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('user.name')->label('Student')->url(fn (Enrollment $record) => Gate::allows('update', $record->user) ? UserResource::getUrl('edit', ['record' => $record->user]) : null)->icon('heroicon-o-user-circle')->weight('medium'),
                TextColumn::make('programVersion.name')->label('Program')->wrap(),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => str($state)->replace('_', ' ')->title())->color(fn ($state) => $state === 'completed' ? 'success' : 'primary'),
                TextColumn::make('created_at')->label('Assigned')->since()->dateTimeTooltip(),
            ])->emptyStateHeading('No training assigned yet')->emptyStateDescription('Assign a published program to an approved student to get started.')->emptyStateIcon('heroicon-o-academic-cap');
    }
}
