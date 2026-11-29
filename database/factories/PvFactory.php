<?php

namespace Database\Factories;

use App\Enums\Cycle;
use App\Models\AnneeAcademique;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Pv;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PvFactory extends Factory
{
    protected $model = Pv::class;

    public function definition(): array
    {
        $utilisateur = User::query()->first() ?? User::factory()->create();

        $departement = Departement::firstOrCreate(
            ['code' => 'FACT'],
            ['nom' => 'Département factice']
        );

        $filiere = Filiere::firstOrCreate(
            ['code' => 'FACT', 'cycle' => Cycle::Licence->value],
            ['departement_id' => $departement->id, 'nom' => 'Filière factice', 'actif' => true]
        );

        $annee = AnneeAcademique::firstOrCreate(
            ['libelle' => '2025-2026'],
            ['annee_debut' => 2025, 'annee_fin' => 2026]
        );

        $niveau = Niveau::firstOrCreate(
            ['code' => 'L3'],
            ['libelle' => 'Licence 3', 'cycle' => Cycle::Licence->value, 'ordre' => 7]
        );

        return [
            'annee_academique_id' => $annee->id,
            'filiere_id' => $filiere->id,
            'sous_filiere_id' => null,
            'niveau_id' => $niveau->id,
            'groupe' => fake()->randomElement(['A', 'B', 'C', 'D', 'E', 'F']),
            'date_deliberation' => fake()->date(),
            'fichier_path' => '2025/FACT/'.Str::uuid().'.pdf',
            'fichier_nom_original' => 'FACT_L3_A_2025-02-14.pdf',
            'fichier_mime' => 'application/pdf',
            'fichier_taille' => fake()->numberBetween(1024, 20000000),
            'fichier_hash' => fake()->sha256(),
            'observations' => fake()->optional()->sentence(),
            'created_by' => $utilisateur->id,
        ];
    }
}
