<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Person & account access')->description('Manage identity, approval and permission settings.')->icon('heroicon-o-users')->columnSpanFull()->columns(2)->schema([
                    TextInput::make('name')
                        ->required(),
                    TextInput::make('email')
                        ->label('Email address')
                        ->email()
                        ->unique(ignoreRecord: true)
                        ->required(),
                    DateTimePicker::make('email_verified_at')->visible(fn () => auth()->user()->hasRole('super_administrator')),
                    TextInput::make('password')
                        ->password()->revealable()->helperText('Use at least 12 characters. Leave blank when keeping the current password.')
                        ->minLength(12)
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->required(fn (string $operation): bool => $operation === 'create'),
                    Select::make('status')->options([
                        'pending_approval' => 'Pending Approval', 'active' => 'Active',
                        'in_training' => 'In Training', 'under_review' => 'Under Review',
                        'qualified' => 'Qualified', 'not_qualified' => 'Not Qualified', 'suspended' => 'Suspended',
                    ])->required()->default('pending_approval'),
                    Select::make('roles')->relationship('roles', 'name')->multiple()->preload()
                        ->visible(fn () => auth()->user()->hasRole('super_administrator')),
                ]),
            ]);
    }
}
