<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')->paginated([10, 25, 50])->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('name')->label('Person')->description(fn ($record) => $record->email)->icon('heroicon-o-user-circle')->weight('semibold')->searchable(['name', 'email'])->sortable(),
                TextColumn::make('roles.name')->label('Role')->formatStateUsing(fn ($state) => str($state)->replace('_', ' ')->title())->color(fn ($state) => match ($state) {
                    'super_administrator' => 'primary','manager' => 'info','instructor' => 'warning',default => 'gray'
                }),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => str($state)->replace('_', ' ')->title())->color(fn ($state) => match ($state) {
                    'active','qualified' => 'success','pending_approval','under_review' => 'warning','suspended','not_qualified' => 'danger','in_training' => 'info',default => 'gray'
                })->icon(fn ($state) => match ($state) {
                    'active','qualified' => 'heroicon-o-check-circle','pending_approval' => 'heroicon-o-clock','suspended' => 'heroicon-o-no-symbol',default => 'heroicon-o-user'
                })->sortable(),
                IconColumn::make('email_verified_at')->label('Email verified')->boolean()->getStateUsing(fn ($record) => (bool) $record->email_verified_at)->trueIcon('heroicon-o-check-badge')->falseIcon('heroicon-o-envelope')->trueColor('success')->falseColor('warning'),
                TextColumn::make('created_at')->label('Joined')->date('M j, Y')->sortable()->toggleable(),
            ])->filters([SelectFilter::make('status')->options(['pending_approval' => 'Pending approval', 'active' => 'Active', 'in_training' => 'In training', 'under_review' => 'Under review', 'qualified' => 'Qualified', 'not_qualified' => 'Not qualified', 'suspended' => 'Suspended']), SelectFilter::make('roles')->label('Role')->relationship('roles', 'name'), TernaryFilter::make('email_verified_at')->label('Email verified')->nullable()])
            ->recordActions([EditAction::make()->label('Manage')->icon('heroicon-o-pencil-square')->button()->outlined()])
            ->emptyStateIcon('heroicon-o-folder-open')->emptyStateHeading('No records yet')->emptyStateDescription('Create your first record or adjust the current filters.');
    }
}
