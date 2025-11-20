<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
     * Funcion para que el super Administrador tenga aceesoa  todo .
     */
    public function boot(): void
    {
        Gate::before(function ($user, $ability) {
        return $user->hasRole('Super Admin') ? true : null;
        });
    }
}
