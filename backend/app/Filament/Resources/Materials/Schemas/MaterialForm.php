<?php

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([Section::make('Private material library')->description('Upload a video or PDF. Export Word documents and PowerPoint slides to PDF before uploading. For narrated or animated presentations, export a video. Files cannot be replaced after creation.')->icon('heroicon-o-film')->columnSpanFull()->schema([
            TextInput::make('name')->required()->maxLength(255),
            FileUpload::make('path')->label('Video or document')->disk('local')->directory('materials')->visibility('private')->acceptedFileTypes(['video/mp4', 'video/webm', 'application/pdf'])->maxSize(512000)->required()->helperText('MP4, WebM or PDF. Maximum 500 MB. Use the local backend launcher to apply PHP upload limits.'),
        ])]);
    }
}
