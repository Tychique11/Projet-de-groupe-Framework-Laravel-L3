<?php

namespace App\Enums;

enum RoleNom: string
{
    case Da = 'da';
    case ChefDepartement = 'chef_departement';

    public function libelle(): string
    {
        return match ($this) {
            self::Da => 'Directeur adjoint',
            self::ChefDepartement => 'Chef de département',
        };
    }
}
