<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Assign a training program')->description('Choose an approved student and a published curriculum edition.')->icon('heroicon-o-user-group')->columnSpanFull()->columns(2)->schema([
                    Select::make('user_id')
                        ->relationship('user', 'name', fn ($query) => $query->whereIn('status', ['active', 'in_training'])->whereNotNull('email_verified_at'))
                        ->searchable()->preload()
                        ->required(),
                    Select::make('program_version_id')
                        ->relationship('programVersion', 'name', fn ($query) => $query->whereNotNull('published_at'))
                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->name.' · v'.$record->version)
                        ->searchable()->preload()
                        ->required(),
                ]),
            ]);
    }
}
