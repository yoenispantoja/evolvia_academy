<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AcademyOverview;
use App\Filament\Widgets\AcademyStats;
use App\Filament\Widgets\RecentEnrollments;

class Dashboard extends \Filament\Pages\Dashboard
{
    protected static ?string $title = 'Academy overview';

    public function getSubheading(): ?string
    {
        return 'Your people, training and next steps in one place.';
    }

    public function getWidgets(): array
    {
        return [AcademyOverview::class, AcademyStats::class, RecentEnrollments::class];
    }
}
