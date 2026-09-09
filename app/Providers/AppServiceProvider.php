<?php

namespace App\Providers;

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
        // Local timezone Indonesia
        /* config(['app.locale' => 'id']);
        Carbon::setLocale('id'); */

        // Bootstrap
        Paginator::useBootstrapFive();
        Paginator::useBootstrapFour();

        /* Gate::before(function (User $user, string $ability) {
            if ($user->role->name === $ability) {
                return true;
            }
        }); */

        Gate::define('admin', fn($user) => $user->role->name === 'Admin');
        Gate::define('staf admin', fn($user) => $user->role->name === 'Staff');
        Gate::define('dokter', fn($user) => $user->role->name === 'Dokter');
    }
}
