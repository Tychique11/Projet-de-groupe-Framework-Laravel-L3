<?php

namespace App\Http\Controllers;

use App\Models\Pv;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $utilisateur = auth()->user();

        $stats = [
            'total_pv' => Pv::accessiblePar($utilisateur)->count(),
            'pv_par_filiere' => Pv::accessiblePar($utilisateur)
                ->selectRaw('filiere_id, COUNT(*) as total')
                ->groupBy('filiere_id')
                ->with('filiere')
                ->get(),
            'derniers_pv' => Pv::accessiblePar($utilisateur)
                ->with(['anneeAcademique', 'filiere', 'sousFiliere', 'niveau', 'auteur'])
                ->orderByDesc('created_at')
                ->take(5)
                ->get(),
        ];

        return view('dashboard', ['stats' => $stats]);
    }
}
