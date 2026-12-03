<x-filament-widgets::widget>
<nav class="academy-shortcuts" aria-label="Academy shortcuts">
 @can('users.manage')<a href="{{ \App\Filament\Resources\Users\UserResource::getUrl() }}"><x-heroicon-o-users />Manage people<x-heroicon-o-arrow-up-right /></a>@endcan
 @can('programs.manage')<a href="{{ \App\Filament\Resources\TrainingPrograms\TrainingProgramResource::getUrl() }}"><x-heroicon-o-academic-cap />Training programs<x-heroicon-o-arrow-up-right /></a>@endcan
 @can('enrollments.manage')<a href="{{ \App\Filament\Resources\Enrollments\EnrollmentResource::getUrl('create') }}"><x-heroicon-o-user-plus />Assign training<x-heroicon-o-arrow-up-right /></a>@endcan
</nav>
</x-filament-widgets::widget>