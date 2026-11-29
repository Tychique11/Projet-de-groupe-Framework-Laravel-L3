<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Failed as ConnexionEchouee;
use Illuminate\Auth\Events\Login as ConnexionReussie;
use Illuminate\Auth\Events\Logout as Deconnexion;

class JournaliserConnexion
{
    public function connexionReussie(ConnexionReussie $evenement): void
    {
        activity('connexion')
            ->performedOn($evenement->user)
            ->causedBy($evenement->user)
            ->event('connexion_reussie')
            ->log('Connexion réussie.');
    }

    public function deconnexion(Deconnexion $evenement): void
    {
        activity('connexion')
            ->performedOn($evenement->user)
            ->causedBy($evenement->user)
            ->event('deconnexion')
            ->log('Déconnexion.');
    }

    public function connexionEchouee(ConnexionEchouee $evenement): void
    {
        activity('connexion')
            ->withProperties(['email' => $evenement->credentials['email'] ?? null])
            ->event('connexion_echouee')
            ->log('Échec de connexion.');
    }
}
