<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        Gate::define('manage-contracts', fn (User $user): bool => in_array($user->role, ['owner', 'legal_reviewer', 'contract_manager'], true));
        Gate::define('manage-team', fn (User $user): bool => $user->role === 'owner');

        RateLimiter::for('workspace-assistant', fn (Request $request): Limit => Limit::perMinute(8)->by((string) ($request->user()?->id ?? $request->ip())));
        RateLimiter::for('site-assistant', fn (Request $request): Limit => Limit::perMinute(5)->by('site-assistant:'.$request->ip()));
    }
}
