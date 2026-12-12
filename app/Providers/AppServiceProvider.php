<?php

namespace App\Providers;

use App\Models\User;
use App\Role;
use Illuminate\Pagination\Paginator;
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
        Gate::define('kirimEmail', function (User $user) {
            return true;
        });

        Paginator::useBootstrapFive();

        Gate::define('kelolaMasterData', fn (User $user): bool => $user->role === Role::Admin);
    }
}
