<?php

namespace App\Filament\Widgets;

use App\Models\Enrollment;
use App\Models\TrainingProgram;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AcademyStats extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return auth()->user()?->can('users.manage') && auth()->user()?->can('programs.manage') && auth()->user()?->can('enrollments.manage');
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Students', User::role('student')->count())->icon('heroicon-o-users')->description('Registered applicants & learners')->color('primary')->extraAttributes(['class' => 'academy-stat-purple']),
            Stat::make('Awaiting approval', User::role('student')->where('status', 'pending_approval')->count())->icon('heroicon-o-clock')->description('Applicants ready for review')->color('warning')->extraAttributes(['class' => 'academy-stat-amber']),
            Stat::make('Published programs', TrainingProgram::where('status', 'published')->count())->icon('heroicon-o-academic-cap')->description('Programs marked as published')->color('success')->extraAttributes(['class' => 'academy-stat-teal']),
            Stat::make('Enrollments', Enrollment::count())->icon('heroicon-o-user-group')->description('Total training assignments')->color('info')->extraAttributes(['class' => 'academy-stat-blue']),
        ];
    }
}
