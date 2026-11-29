<?php

namespace App\Providers;

use App\Listeners\JournaliserConnexion;
use App\Models\User;
use Illuminate\Auth\Events\Failed as ConnexionEchouee;
use Illuminate\Auth\Events\Login as ConnexionReussie;
use Illuminate\Auth\Events\Logout as Deconnexion;
use Illuminate\Support\Facades\Event;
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

        Event::listen(ConnexionReussie::class, [JournaliserConnexion::class, 'connexionReussie']);
        Event::listen(Deconnexion::class, [JournaliserConnexion::class, 'deconnexion']);
        Event::listen(ConnexionEchouee::class, [JournaliserConnexion::class, 'connexionEchouee']);
    }
}
