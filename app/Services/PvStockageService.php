<?php

namespace App\Services;

use App\Models\AnneeAcademique;
use App\Models\Filiere;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class PvStockageService
{
    private const EXTENSIONS_AUTORISEES = ['pdf', 'jpg', 'jpeg', 'png'];

    private const MIMES_AUTORISES = ['application/pdf', 'image/jpeg', 'image/png'];

    private const TAILLE_MAX = 20971520;

    public function enregistrer(UploadedFile $fichier, ?int $anneeAcademiqueId = null, ?int $filiereId = null): array
    {
        $this->verifierFichier($fichier);

        $anneeId = $anneeAcademiqueId ?? request()->input('annee_academique_id');
        $filiereIdValeur = $filiereId ?? request()->input('filiere_id');

        $annee = AnneeAcademique::query()->find($anneeId);
        $filiere = Filiere::query()->find($filiereIdValeur);

        if (! $annee || ! $filiere) {
            throw new RuntimeException('Impossible de determiner le dossier de stockage du PV.');
        }

        $extension = strtolower($fichier->getClientOriginalExtension());
        $nomFichier = Str::uuid().'.'.$extension;
        $dossier = substr($annee->libelle, 0, 4).'/'.$filiere->code;
        $chemin = $dossier.'/'.$nomFichier;

        Storage::disk('pv')->putFileAs($dossier, $fichier, $nomFichier, 'private');

        return [
            'fichier_path' => $chemin,
            'fichier_nom_original' => $fichier->getClientOriginalName(),
            'fichier_mime' => $fichier->getMimeType(),
            'fichier_taille' => $fichier->getSize(),
            'fichier_hash' => hash_file('sha256', $fichier->getRealPath()),
        ];
    }

    private function verifierFichier(UploadedFile $fichier): void
    {
        $extension = strtolower($fichier->getClientOriginalExtension());

        if (! in_array($extension, self::EXTENSIONS_AUTORISEES, true)) {
            throw ValidationException::withMessages([
                'fichier' => 'Le fichier doit etre un PDF, un JPG ou un PNG.',
            ]);
        }

        if (! in_array($fichier->getMimeType(), self::MIMES_AUTORISES, true)) {
            throw ValidationException::withMessages([
                'fichier' => 'Le type du fichier doit etre PDF, JPG ou PNG.',
            ]);
        }

        if ($fichier->getSize() > self::TAILLE_MAX) {
            throw ValidationException::withMessages([
                'fichier' => 'Le fichier ne doit pas depasser 20 Mo.',
            ]);
        }
    }
}
