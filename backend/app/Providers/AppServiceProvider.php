<?php

namespace App\Providers;

use App\Models\ProgramVersion;
use App\Policies\ProgramVersionPolicy;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function ($user, string $token): string {
            return config('app.frontend_url').'/reset-password?token='.urlencode($token).'&email='.urlencode($user->email);
        });
        // Native filter buttons keep their visible label and accessible name aligned.
        Table::configureUsing(fn (Table $table) => $table->filtersTriggerAction(fn (Action $action) => $action->button()->label('Filters')));
        Gate::policy(ProgramVersion::class, ProgramVersionPolicy::class);
    }
}
