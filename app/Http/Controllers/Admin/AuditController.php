<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class AuditController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $requete): View
    {
        $this->authorize('voir-audit');

        $donnees = $requete->validate([
            'causer_id' => ['nullable', 'integer'],
            'utilisateur' => ['nullable', 'integer'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date'],
            'event' => ['nullable', 'string', 'max:100'],
            'log_name' => ['nullable', 'string', 'max:100'],
            'objet' => ['nullable', 'string', 'max:255'],
        ], [
            'causer_id.integer' => 'L’utilisateur sélectionné est invalide.',
            'utilisateur.integer' => 'L’utilisateur sélectionné est invalide.',
            'date_debut.date' => 'La date de début est invalide.',
            'date_fin.date' => 'La date de fin est invalide.',
            'event.max' => 'L’événement ne doit pas dépasser 100 caractères.',
            'log_name.max' => 'Le journal ne doit pas dépasser 100 caractères.',
            'objet.max' => 'L’objet ne doit pas dépasser 255 caractères.',
        ]);

        $causerId = $donnees['causer_id'] ?? $donnees['utilisateur'] ?? null;

        $criteres = [
            'causer_id' => $causerId,
            'date_debut' => $donnees['date_debut'] ?? null,
            'date_fin' => $donnees['date_fin'] ?? null,
            'event' => $donnees['event'] ?? null,
            'log_name' => $donnees['log_name'] ?? null,
            'objet' => $donnees['objet'] ?? null,
        ];

        $activites = Activity::query()
            ->with(['causer', 'subject'])
            ->when($causerId !== null, fn ($requete) => $requete->where('causer_id', $causerId))
            ->when($criteres['date_debut'] !== null, fn ($requete) => $requete->whereDate('created_at', '>=', $criteres['date_debut']))
            ->when($criteres['date_fin'] !== null, fn ($requete) => $requete->whereDate('created_at', '<=', $criteres['date_fin']))
            ->when($criteres['event'] !== null, fn ($requete) => $requete->where('event', $criteres['event']))
            ->when($criteres['log_name'] !== null, fn ($requete) => $requete->where('log_name', $criteres['log_name']))
            ->when($criteres['objet'] !== null, fn ($requete) => $requete->where('subject_type', 'like', '%'.$criteres['objet'].'%'))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.audit.index', [
            'activites' => $activites,
            'criteres' => $criteres,
            'utilisateurs' => User::query()->orderBy('name')->get(['id', 'name']),
            'evenements' => Activity::query()->whereNotNull('event')->distinct()->orderBy('event')->pluck('event'),
            'logs' => Activity::query()->whereNotNull('log_name')->distinct()->orderBy('log_name')->pluck('log_name'),
        ]);
    }
}
