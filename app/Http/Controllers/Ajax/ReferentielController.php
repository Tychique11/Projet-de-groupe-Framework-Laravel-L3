<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Niveau;
use Illuminate\Http\JsonResponse;

class ReferentielController extends Controller
{
    public function sousFilieres(Filiere $filiere): JsonResponse
    {
        return response()->json(
            $filiere->sousFilieres()
                ->where('actif', true)
                ->orderBy('code')
                ->get(['id', 'code', 'nom'])
        );
    }

    public function niveaux(Filiere $filiere): JsonResponse
    {
        return response()->json(
            Niveau::query()
                ->where('cycle', $filiere->cycle->value)
                ->orderBy('ordre')
                ->get(['id', 'code', 'libelle', 'cycle'])
        );
    }
}
