<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class AcademyOverview extends Widget
{
    protected string $view = 'filament.widgets.academy-overview';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;
}
