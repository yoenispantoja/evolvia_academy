<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PeopleStats extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return (bool) auth()->user()?->can('users.manage');
    }

    protected function getStats(): array
    {
        return [
            Stat::make('People in your academy', User::count())->icon('heroicon-o-users')->description('Students and team members')->extraAttributes(['class' => 'academy-stat-purple']),
            Stat::make('Pending approval', User::where('status', 'pending_approval')->count())->icon('heroicon-o-clock')->description('Accounts awaiting a decision')->extraAttributes(['class' => 'academy-stat-amber']),
            Stat::make('Active accounts', User::whereIn('status', ['active', 'in_training', 'under_review', 'qualified'])->count())->icon('heroicon-o-check-badge')->description('Approved accounts with access')->extraAttributes(['class' => 'academy-stat-teal']),
        ];
    }
}
