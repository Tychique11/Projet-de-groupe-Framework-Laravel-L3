<?php

namespace App\Policies;

use App\Models\Pv;
use App\Models\User;

class PvPolicy
{
    public function viewAny(User $utilisateur): bool
    {
        return $utilisateur->is_active;
    }

    public function view(User $utilisateur, Pv $pv): bool
    {
        return $this->peutAgirSur($utilisateur, $pv);
    }

    public function create(User $utilisateur): bool
    {
        if (! $utilisateur->is_active) {
            return false;
        }

        return $utilisateur->estDa() || count($utilisateur->idsFilieresAutorisees()) > 0;
    }

    public function update(User $utilisateur, Pv $pv): bool
    {
        return $this->peutAgirSur($utilisateur, $pv);
    }

    public function delete(User $utilisateur, Pv $pv): bool
    {
        return $this->peutAgirSur($utilisateur, $pv);
    }

    public function restore(User $utilisateur, Pv $pv): bool
    {
        return $utilisateur->is_active && $utilisateur->estDa();
    }

    public function forceDelete(User $utilisateur, Pv $pv): bool
    {
        return false;
    }

    private function peutAgirSur(User $utilisateur, Pv $pv): bool
    {
        if (! $utilisateur->is_active) {
            return false;
        }

        if ($pv->trashed()) {
            return $utilisateur->estDa();
        }

        return $utilisateur->estDa()
            || in_array($pv->filiere_id, $utilisateur->idsFilieresAutorisees(), true);
    }
}
