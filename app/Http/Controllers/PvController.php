<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePvRequest;
use App\Http\Requests\UpdatePvRequest;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Pv;
use App\Models\User;
use App\Services\PvStockageService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PvController extends Controller
{
    use AuthorizesRequests;

    private const GROUPES = ['A', 'B', 'C', 'D', 'E', 'F'];

    public function index(Request $requete)
    {
        $this->authorize('viewAny', Pv::class);

        $utilisateur = auth()->user();
        $criteres = array_filter(
            $requete->only(['annee_academique_id', 'filiere_id', 'sous_filiere_id', 'niveau_id', 'groupe']),
            fn ($valeur) => $valeur !== null && $valeur !== ''
        );

        $pvs = Pv::accessiblePar($utilisateur)
            ->filtrer($criteres)
            ->with(['anneeAcademique', 'filiere', 'sousFiliere', 'niveau', 'auteur'])
            ->orderByDesc('date_deliberation')
            ->paginate(15)
            ->withQueryString();

        return view('pv.index', array_merge(
            ['pvs' => $pvs, 'criteres' => $criteres],
            $this->donneesFormulaire($utilisateur)
        ));
    }

    public function create()
    {
        $this->authorize('create', Pv::class);

        return view('pv.create', $this->donneesFormulaire(auth()->user()));
    }

    public function depotMultiple()
    {
        $this->authorize('create', Pv::class);

        $utilisateur = auth()->user();

        return view('pv.depot_multiple', [
            'annees' => AnneeAcademique::query()->orderBy('annee_debut')->get(),
            'groupes' => self::GROUPES,
            'referentiels' => $this->referentiels($utilisateur),
        ]);
    }

    public function store(StorePvRequest $requete): JsonResponse|RedirectResponse
    {
        $donnees = $requete->validated();
        $fichier = $donnees['fichier'];
        unset($donnees['fichier']);

        $infosFichier = app(PvStockageService::class)->enregistrer(
            $fichier,
            (int) $donnees['annee_academique_id'],
            (int) $donnees['filiere_id']
        );

        $pv = Pv::query()->create(array_merge($donnees, $infosFichier));

        $avertissement = Pv::withTrashed()
            ->where('fichier_hash', $infosFichier['fichier_hash'])
            ->whereKeyNot($pv->id)
            ->exists()
            ? 'Un fichier identique existe déjà dans l’application.'
            : null;

        if ($requete->expectsJson()) {
            return response()->json([
                'id' => $pv->id,
                'message' => 'Le PV a été déposé.',
                'url' => route('pv.show', $pv),
                'avertissement' => $avertissement,
            ], 201);
        }

        $redirection = redirect()->route('pv.show', $pv)->with('succes', 'Le PV a été déposé.');

        return $avertissement !== null
            ? $redirection->with('avertissement', $avertissement)
            : $redirection;
    }

    public function show(Pv $pv)
    {
        $this->authorize('view', $pv);

        return view('pv.show', ['pv' => $pv]);
    }

    public function apercu(Pv $pv)
    {
        $this->authorize('view', $pv);
        $this->journaliser($pv, 'consulté', 'PV consulté');

        if (! Storage::disk('pv')->exists($pv->fichier_path)) {
            abort(404);
        }

        return response()->file(
            Storage::disk('pv')->path($pv->fichier_path),
            ['Content-Type' => $pv->fichier_mime]
        );
    }

    public function telecharger(Pv $pv)
    {
        $this->authorize('view', $pv);
        $this->journaliser($pv, 'téléchargé', 'PV téléchargé');

        if (! Storage::disk('pv')->exists($pv->fichier_path)) {
            abort(404);
        }

        return Storage::disk('pv')->download($pv->fichier_path, $pv->fichier_nom_original);
    }

    public function edit(Pv $pv)
    {
        $this->authorize('update', $pv);

        return view('pv.edit', array_merge($this->donneesFormulaire(auth()->user()), ['pv' => $pv]));
    }

    public function update(UpdatePvRequest $requete, Pv $pv): RedirectResponse
    {
        $donnees = $requete->validated();
        $ancienChemin = $pv->fichier_path;

        if (isset($donnees['fichier'])) {
            $infosFichier = app(PvStockageService::class)->enregistrer(
                $donnees['fichier'],
                (int) $donnees['annee_academique_id'],
                (int) $donnees['filiere_id']
            );
            $donnees = array_merge($donnees, $infosFichier);
        }

        unset($donnees['fichier']);
        $pv->update($donnees);

        if (isset($donnees['fichier_path']) && $donnees['fichier_path'] !== $ancienChemin) {
            Storage::disk('pv')->delete($ancienChemin);
        }

        return redirect()->route('pv.show', $pv)->with('succes', 'Le PV a été modifié.');
    }

    public function destroy(Pv $pv): RedirectResponse
    {
        $this->authorize('delete', $pv);
        $pv->delete();

        return redirect()->route('pv.index')->with('succes', 'Le PV a été supprimé.');
    }

    public function corbeille()
    {
        $this->authorize('voir-corbeille');

        $pvs = Pv::onlyTrashed()
            ->with(['filiere', 'niveau', 'anneeAcademique', 'suppresseur'])
            ->orderByDesc('deleted_at')
            ->paginate(15);

        return view('pv.corbeille', ['pvs' => $pvs]);
    }

    public function restaurer(int $id): RedirectResponse
    {
        $pv = Pv::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $pv);
        $pv->restore();

        return redirect()->route('pv.corbeille')->with('succes', 'Le PV a été restauré.');
    }

    private function donneesFormulaire(User $utilisateur): array
    {
        return [
            'annees' => AnneeAcademique::query()->orderBy('annee_debut')->get(),
            'filieres' => $this->filieresAutorisees($utilisateur),
            'niveaux' => Niveau::query()->orderBy('ordre')->get(),
            'groupes' => self::GROUPES,
        ];
    }

    private function referentiels(User $utilisateur): array
    {
        $filieres = $this->filieresAutorisees($utilisateur)->map(fn (Filiere $filiere) => [
            'id' => $filiere->id,
            'code' => $filiere->code,
            'nom' => $filiere->nom,
            'cycle' => $filiere->cycle->value,
            'sous_filieres' => $filiere->sousFilieres()
                ->where('actif', true)
                ->orderBy('code')
                ->get(['id', 'code'])
                ->all(),
        ])->all();

        $niveaux = Niveau::query()->orderBy('ordre')->get()->map(fn (Niveau $niveau) => [
            'id' => $niveau->id,
            'code' => $niveau->code,
            'cycle' => $niveau->cycle->value,
        ])->all();

        return ['filieres' => $filieres, 'niveaux' => $niveaux];
    }

    private function filieresAutorisees(User $utilisateur)
    {
        $requete = Filiere::query();

        if (! $utilisateur->estDa()) {
            $requete->whereIn('id', $utilisateur->idsFilieresAutorisees());
        }

        return $requete->orderBy('code')->get();
    }

    private function journaliser(Pv $pv, string $evenement, string $description): void
    {
        activity('pv')
            ->performedOn($pv)
            ->causedBy(auth()->user())
            ->event($evenement)
            ->log($description);
    }
}
