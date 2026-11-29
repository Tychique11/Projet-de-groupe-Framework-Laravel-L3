<?php

namespace Database\Seeders;

use App\Enums\RoleNom;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UtilisateursCdSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $motDePasse = env('CD_MOT_DE_PASSE', 'CD@1234');
        $directeurAdjoint = User::query()->where('role', RoleNom::Da)->first();

        $comptes = [
            ['IG', 'Comlan Maurice', 'comlan.maurice@eneam.bj'],
            ['STAT', 'Koffi Ahouansou', 'cd.statistiques@eneam.bj'],
            ['PLAN', 'Aminatou Yebadokpo', 'cd.planification@eneam.bj'],
        ];

        foreach ($comptes as [$codeFiliere, $nom, $email]) {
            $filiere = Filiere::query()->where('code', $codeFiliere)->firstOrFail();

            $utilisateur = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $nom,
                    'password' => Hash::make($motDePasse),
                    'role' => RoleNom::ChefDepartement,
                    'is_active' => true,
                    'created_by' => $directeurAdjoint?->id,
                ]
            );

            $utilisateur->filieres()->sync([$filiere->id]);
        }
    }
}
