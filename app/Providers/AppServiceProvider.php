<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('gerer-utilisateurs', fn (User $utilisateur) => $utilisateur->is_active && $utilisateur->estDa());
        Gate::define('gerer-referentiels', fn (User $utilisateur) => $utilisateur->is_active && $utilisateur->estDa());
        Gate::define('voir-audit', fn (User $utilisateur) => $utilisateur->is_active && $utilisateur->estDa());
        Gate::define('voir-corbeille', fn (User $utilisateur) => $utilisateur->is_active && $utilisateur->estDa());
    }
}
