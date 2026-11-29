<?php

namespace Database\Seeders;

use App\Enums\Cycle;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\SousFiliere;
use Illuminate\Database\Seeder;

class ReferentielsSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            ['IG', 'Informatique de Gestion', Cycle::LicencePro->value],
            ['STAT', 'Statistiques', Cycle::Licence->value],
            ['PLAN', 'Planification', Cycle::Licence->value],
        ];

        $cyclesAttendus = [];
        foreach ($filieres as [$code, , $cycle]) {
            $cyclesAttendus[$code] = $cycle;
        }

        foreach (Filiere::withTrashed()->get() as $filiere) {
            $cycleAttendu = $cyclesAttendus[$filiere->code] ?? null;
            $estCible = $cycleAttendu !== null && $filiere->cycle->value === $cycleAttendu;

            if ($estCible) {
                if ($filiere->trashed()) {
                    $filiere->restore();
                }

                continue;
            }

            if ($filiere->pvs()->withTrashed()->exists()) {
                $filiere->update(['actif' => false]);

                continue;
            }

            $filiere->sousFilieres()->withTrashed()->forceDelete();
            $filiere->forceDelete();
        }

        foreach ($filieres as [$code, $nom, $cycle]) {
            Filiere::updateOrCreate(
                ['code' => $code, 'cycle' => $cycle],
                ['nom' => $nom, 'actif' => true]
            );
        }

        $sousFilieres = [
            ['IG', 'AIP', 'Analyse informatique et programmation'],
            ['IG', 'ARI', 'Administration des réseaux informatiques'],
        ];

        $codesSousFilieres = array_column($sousFilieres, 1);

        foreach (SousFiliere::withTrashed()->get() as $sousFiliere) {
            if (in_array($sousFiliere->code, $codesSousFilieres, true)) {
                if ($sousFiliere->trashed()) {
                    $sousFiliere->restore();
                }

                continue;
            }

            if ($sousFiliere->pvs()->withTrashed()->exists()) {
                $sousFiliere->update(['actif' => false]);

                continue;
            }

            $sousFiliere->forceDelete();
        }

        foreach ($sousFilieres as [$codeFiliere, $code, $nom]) {
            $filiere = Filiere::query()->where('code', $codeFiliere)->firstOrFail();

            SousFiliere::updateOrCreate(
                ['filiere_id' => $filiere->id, 'code' => $code],
                ['nom' => $nom, 'actif' => true]
            );
        }

        $niveaux = [
            ['BTS1', 'BTS, année 1', Cycle::Bts->value, 1],
            ['BTS2', 'BTS, année 2', Cycle::Bts->value, 2],
            ['L1', 'Licence 1', Cycle::Licence->value, 5],
            ['L2', 'Licence 2', Cycle::Licence->value, 6],
            ['L3', 'Licence 3', Cycle::Licence->value, 7],
            ['LP', 'Licence professionnelle', Cycle::LicencePro->value, 8],
            ['M1', 'Master 1', Cycle::Master->value, 9],
            ['M2', 'Master 2', Cycle::Master->value, 10],
        ];

        foreach ($niveaux as [$code, $libelle, $cycle, $ordre]) {
            Niveau::updateOrCreate(
                ['code' => $code],
                ['libelle' => $libelle, 'cycle' => $cycle, 'ordre' => $ordre]
            );
        }

        for ($anneeDebut = 2005; $anneeDebut <= 2026; $anneeDebut++) {
            $anneeFin = $anneeDebut + 1;

            AnneeAcademique::updateOrCreate(
                ['libelle' => $anneeDebut.'-'.$anneeFin],
                ['annee_debut' => $anneeDebut, 'annee_fin' => $anneeFin]
            );
        }
    }
}
