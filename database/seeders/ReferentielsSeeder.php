<?php

namespace Database\Seeders;

use App\Enums\Cycle;
use App\Models\AnneeAcademique;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Niveau;
use Illuminate\Database\Seeder;

class ReferentielsSeeder extends Seeder
{
    public function run(): void
    {
        $departements = [
            ['STAT', 'Statistique'],
            ['INFO', 'Informatique'],
            ['PLAN', 'Planification et Développement'],
            ['MGT', 'Management des Organisations'], // A CONFIRMER
            ['EXPC', 'Expertise Comptable'], // A CONFIRMER
        ];

        foreach ($departements as [$code, $nom]) {
            Departement::updateOrCreate(['code' => $code], ['nom' => $nom]);
        }

        $departementIds = Departement::query()->pluck('id', 'code');

        $filieres = [
            ['PLAN', 'PGP', 'Planification et Gestion des Projets', Cycle::Licence->value, true],
            ['PLAN', 'DLR', 'Développement Local et Régional', Cycle::Licence->value, true],
            ['PLAN', 'EGE', 'Économie et Gestion de l\'Environnement', Cycle::Licence->value, true],
            ['PLAN', 'PGP', 'Planification et Gestion des Projets', Cycle::Master->value, true],
            ['PLAN', 'PEDD', 'Planification et Économie du Développement Durable', Cycle::Licence->value, true], // A CONFIRMER
            ['STAT', 'SDS', 'Statistiques Démographiques et Sociales', Cycle::Licence->value, true],
            ['STAT', 'SES', 'Statistiques Économiques et Sectorielles', Cycle::Licence->value, true],
            ['STAT', 'SE', 'Statistiques Économiques', Cycle::Master->value, true],
            ['STAT', 'SES', 'Statistiques Économiques et Sectorielles', Cycle::Master->value, true],
            ['INFO', 'IG', 'Informatique de Gestion', Cycle::LicencePro->value, true],
            ['INFO', 'RIM', 'Réseau Informatique et Maintenance', Cycle::LicencePro->value, true],
            ['INFO', 'AP', 'Analyse et Programmation', Cycle::Licence->value, true],
            ['INFO', 'RIM', 'Réseau Informatique et Maintenance', Cycle::Licence->value, true],
            ['INFO', 'AUDITINFO', 'Audit Informatique', Cycle::Master->value, true],
            ['INFO', 'GLID', 'Génie Logiciel et Informatique Décisionnelle', Cycle::Master->value, true],
            ['MGT', 'GRH', 'Gestion des Ressources Humaines', Cycle::Licence->value, true], // A CONFIRMER
            ['MGT', 'MKT', 'Marketing', Cycle::Licence->value, true], // A CONFIRMER
            ['MGT', 'ASS', 'Assurance', Cycle::Licence->value, true], // A CONFIRMER
            ['MGT', 'BFM', 'Banque et Finance de Marché', Cycle::Licence->value, true], // A CONFIRMER
            ['MGT', 'BIMF', 'Banque et Institutions de Micro-finance', Cycle::Licence->value, true], // A CONFIRMER
            ['MGT', 'GLOG', 'Gestion de Logistique', Cycle::Licence->value, true], // A CONFIRMER
            ['MGT', 'GTRANS', 'Gestion des Transports', Cycle::Licence->value, true], // A CONFIRMER
            ['MGT', 'MORG', 'Management des Organisations', Cycle::Master->value, true], // A CONFIRMER
            ['EXPC', 'GFC', 'Gestion Financière et Comptable', Cycle::Licence->value, true], // A CONFIRMER
            ['EXPC', 'EXPC', 'Expertise Comptable', Cycle::Master->value, true], // A CONFIRMER
            ['EXPC', 'CG', 'Comptabilité-Gestion', Cycle::Bts->value, false], // A CONFIRMER
            ['MGT', 'MA', 'Marketing et Action Commerciale', Cycle::Bts->value, false], // A CONFIRMER
            ['MGT', 'BFE', 'Banque et Finance d\'Entreprise', Cycle::Bts->value, false], // A CONFIRMER
            ['INFO', 'IG', 'Informatique de Gestion', Cycle::Bts->value, false], // A CONFIRMER
            ['MGT', 'BF', 'Banque et Finances', Cycle::AncienCycle->value, false], // A CONFIRMER
            ['EXPC', 'CGA', 'Contrôle de Gestion et Audit', Cycle::AncienCycle->value, false], // A CONFIRMER
            ['STAT', 'ST', 'Statistiques', Cycle::AncienCycle->value, false], // A CONFIRMER
        ];

        foreach ($filieres as [$departementCode, $code, $nom, $cycle, $actif]) {
            Filiere::updateOrCreate(
                ['code' => $code, 'cycle' => $cycle],
                [
                    'departement_id' => $departementIds[$departementCode],
                    'nom' => $nom,
                    'actif' => $actif,
                ]
            );
        }

        $niveaux = [
            ['BTS1', 'BTS, année 1', Cycle::Bts->value, 1],
            ['BTS2', 'BTS, année 2', Cycle::Bts->value, 2],
            ['DTSS1', 'DTSS, année 1', Cycle::Dtss->value, 3], // A CONFIRMER
            ['DTSS2', 'DTSS, année 2', Cycle::Dtss->value, 4], // A CONFIRMER
            ['L1', 'Licence 1', Cycle::Licence->value, 5],
            ['L2', 'Licence 2', Cycle::Licence->value, 6],
            ['L3', 'Licence 3', Cycle::Licence->value, 7],
            ['LP', 'Licence professionnelle', Cycle::LicencePro->value, 8],
            ['M1', 'Master 1', Cycle::Master->value, 9],
            ['M2', 'Master 2', Cycle::Master->value, 10],
            ['AC1', 'Ancien cycle, année 1', Cycle::AncienCycle->value, 11],
            ['AC2', 'Ancien cycle, année 2', Cycle::AncienCycle->value, 12],
            ['AC3', 'Ancien cycle, année 3', Cycle::AncienCycle->value, 13],
            ['AC4', 'Ancien cycle, année 4', Cycle::AncienCycle->value, 14],
            ['AC5', 'Ancien cycle, année 5', Cycle::AncienCycle->value, 15],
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
