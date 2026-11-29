<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Cycle;
use App\Http\Controllers\Controller;
use App\Models\Departement;
use App\Models\Filiere;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FiliereController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $this->authorize('gerer-referentiels');

        $filieres = Filiere::query()
            ->with('departement')
            ->orderBy('code')
            ->orderBy('cycle')
            ->paginate(15);

        return view('admin.filieres.index', ['filieres' => $filieres]);
    }

    public function create(): View
    {
        $this->authorize('gerer-referentiels');

        return view('admin.filieres.create', $this->donneesFormulaire());
    }

    public function store(Request $requete): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        $donnees = $requete->validate($this->regles($requete), $this->messages());

        Filiere::query()->create($donnees);

        return redirect()->route('admin.filieres.index')->with('succes', 'La filière a été créée.');
    }

    public function edit(Filiere $filiere): View
    {
        $this->authorize('gerer-referentiels');

        return view('admin.filieres.edit', array_merge($this->donneesFormulaire(), ['filiere' => $filiere]));
    }

    public function update(Request $requete, Filiere $filiere): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        $donnees = $requete->validate($this->regles($requete, $filiere->id), $this->messages());

        $filiere->update($donnees);

        return redirect()->route('admin.filieres.index')->with('succes', 'La filière a été modifiée.');
    }

    public function destroy(Filiere $filiere): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        if ($filiere->pvs()->withTrashed()->exists()) {
            return back()->with('erreur', 'Une filière rattachée à des PV ne peut pas être supprimée : désactivez-la.');
        }

        $filiere->delete();

        return redirect()->route('admin.filieres.index')->with('succes', 'La filière a été supprimée.');
    }

    private function regles(Request $requete, ?int $ignore = null): array
    {
        $codeUnique = Rule::unique('filieres', 'code')
            ->where(fn ($requeteUnique) => $requeteUnique
                ->where('cycle', $requete->input('cycle'))
                ->whereNull('deleted_at'));

        if ($ignore !== null) {
            $codeUnique->ignore($ignore);
        }

        return [
            'departement_id' => ['required', 'integer', 'exists:departements,id'],
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9]+$/', $codeUnique],
            'nom' => ['required', 'string', 'max:255'],
            'cycle' => ['required', Rule::enum(Cycle::class)],
            'annee_debut' => ['nullable', 'integer', 'digits:4', 'min:1900', 'max:2100'],
            'annee_fin' => ['nullable', 'integer', 'digits:4', 'min:1900', 'max:2100', 'gte:annee_debut'],
            'actif' => ['boolean'],
        ];
    }

    private function donneesFormulaire(): array
    {
        return [
            'departements' => Departement::query()->orderBy('code')->get(),
            'cycles' => array_map(
                fn (Cycle $cycle) => ['value' => $cycle->value, 'libelle' => $cycle->libelle()],
                Cycle::cases()
            ),
        ];
    }

    private function messages(): array
    {
        return [
            'departement_id.required' => 'Le département est obligatoire.',
            'departement_id.exists' => 'Le département sélectionné n’existe pas.',
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 20 caractères.',
            'code.regex' => 'Le code doit contenir uniquement des majuscules et des chiffres.',
            'code.unique' => 'Ce code existe déjà pour ce cycle.',
            'nom.required' => 'Le nom est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'cycle.required' => 'Le cycle est obligatoire.',
            'annee_debut.digits' => 'L’année de début doit comporter 4 chiffres.',
            'annee_fin.digits' => 'L’année de fin doit comporter 4 chiffres.',
            'annee_fin.gte' => 'L’année de fin doit être postérieure à l’année de début.',
        ];
    }
}
