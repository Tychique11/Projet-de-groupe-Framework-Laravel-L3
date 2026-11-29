<?php

namespace Database\Seeders;

use App\Enums\RoleNom;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UtilisateurDaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $nom = env('DA_NOM');
        $email = env('DA_EMAIL');
        $motDePasse = env('DA_MOT_DE_PASSE');

        if (! $email || ! $motDePasse) {
            $this->command?->warn('Compte DA non créé : définissez DA_EMAIL et DA_MOT_DE_PASSE dans le fichier .env.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $nom ?: 'Directeur Adjoint',
                'role' => RoleNom::Da,
                'is_active' => true,
                'password' => Hash::make($motDePasse),
            ]
        );
    }
}
