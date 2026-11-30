<?php

namespace Database\Seeders;

use App\Enums\RoleNom;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Pv;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PvDemoSeeder extends Seeder
{
    public function run(): void
    {
        $annee = AnneeAcademique::query()->where('libelle', '2025-2026')->firstOrFail();
        $niveau = Niveau::query()->where('code', 'L3')->firstOrFail();
        $auteur = User::query()->where('role', RoleNom::Da)->first()
            ?? User::query()->first()
            ?? User::factory()->create();

        $filieres = Filiere::query()
            ->whereIn('code', ['IG', 'STAT', 'PLAN'])
            ->orderBy('code')
            ->get()
            ->keyBy('code');

        $depots = [
            ['IG', 'A', '2025-10-14'],
            ['IG', 'B', '2025-10-15'],
            ['IG', 'X', '2025-10-16'],
            ['STAT', 'A', '2025-11-10'],
            ['STAT', 'B', '2025-11-11'],
            ['PLAN', 'A', '2025-12-02'],
        ];

        foreach ($depots as $index => $depot) {
            $filiere = $filieres->get($depot[0]);

            if ($filiere === null) {
                continue;
            }

            $groupe = $depot[1] === 'X' ? null : $depot[1];
            $date = $depot[2];
            $hash = hash('sha256', 'pv-demo-'.$depot[0].'-'.$date.'-'.$groupe);
            $chemin = substr($annee->libelle, 0, 4).'/'.$filiere->code.'/pv-demo-'.$index.'.pdf';

            Pv::query()->firstOrCreate(
                ['fichier_hash' => $hash],
                [
                    'annee_academique_id' => $annee->id,
                    'filiere_id' => $filiere->id,
                    'sous_filiere_id' => null,
                    'niveau_id' => $niveau->id,
                    'groupe' => $groupe,
                    'date_deliberation' => $date,
                    'fichier_path' => $chemin,
                    'fichier_nom_original' => $filiere->code.'_L3_'.($groupe ?? 'X').'_'.$date.'.pdf',
                    'fichier_mime' => 'application/pdf',
                    'fichier_taille' => 2048,
                    'fichier_hash' => $hash,
                    'observations' => 'PV de démonstration.',
                    'created_by' => $auteur->id,
                ]
            );

            if (! Storage::disk('pv')->exists($chemin)) {
                Storage::disk('pv')->put($chemin, '%PDF-1.4 PV de demonstration ENEAM');
            }
        }
    }
}
