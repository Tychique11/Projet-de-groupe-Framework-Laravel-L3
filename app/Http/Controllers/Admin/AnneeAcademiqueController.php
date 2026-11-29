<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnneeAcademiqueController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $this->authorize('gerer-referentiels');

        $annees = AnneeAcademique::query()
            ->withCount('pvs')
            ->orderByDesc('annee_debut')
            ->paginate(15);

        return view('admin.annees.index', ['annees' => $annees]);
    }

    public function create(): View
    {
        $this->authorize('gerer-referentiels');

        return view('admin.annees.create');
    }

    public function store(Request $requete): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        $donnees = $requete->validate($this->regles($requete), $this->messages());

        AnneeAcademique::query()->create($donnees);

        return redirect()->route('admin.annees.index')->with('succes', 'L’année académique a été créée.');
    }

    public function edit(AnneeAcademique $annee): View
    {
        $this->authorize('gerer-referentiels');

        return view('admin.annees.edit', ['annee' => $annee]);
    }

    public function update(Request $requete, AnneeAcademique $annee): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        $donnees = $requete->validate($this->regles($requete, $annee->id), $this->messages());

        $annee->update($donnees);

        return redirect()->route('admin.annees.index')->with('succes', 'L’année académique a été modifiée.');
    }

    public function destroy(AnneeAcademique $annee): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        if ($annee->pvs()->withTrashed()->exists()) {
            return back()->with('erreur', 'Une année académique utilisée par des PV ne peut pas être supprimée.');
        }

        $annee->delete();

        return redirect()->route('admin.annees.index')->with('succes', 'L’année académique a été supprimée.');
    }

    private function regles(Request $requete, ?int $ignore = null): array
    {
        $libelleUnique = Rule::unique('annees_academiques', 'libelle');

        if ($ignore !== null) {
            $libelleUnique->ignore($ignore);
        }

        return [
            'libelle' => [
                'required', 'string', 'size:9', 'regex:/^\d{4}-\d{4}$/', $libelleUnique,
                function ($attribut, $valeur, $fail) use ($requete) {
                    $attendu = $requete->input('annee_debut').'-'.$requete->input('annee_fin');

                    if ($valeur !== $attendu) {
                        $fail('Le libellé doit correspondre aux années de début et de fin.');
                    }
                },
            ],
            'annee_debut' => ['required', 'integer', 'digits:4', 'min:1900', 'max:2100'],
            'annee_fin' => ['required', 'integer', 'digits:4', 'min:1900', 'max:2100'],
        ];
    }

    private function messages(): array
    {
        return [
            'libelle.required' => 'Le libellé est obligatoire.',
            'libelle.size' => 'Le libellé doit être au format AAAA-AAAA.',
            'libelle.regex' => 'Le libellé doit être au format AAAA-AAAA.',
            'libelle.unique' => 'Cette année académique existe déjà.',
            'annee_debut.required' => 'L’année de début est obligatoire.',
            'annee_debut.digits' => 'L’année de début doit comporter 4 chiffres.',
            'annee_fin.required' => 'L’année de fin est obligatoire.',
            'annee_fin.digits' => 'L’année de fin doit comporter 4 chiffres.',
        ];
    }
}
