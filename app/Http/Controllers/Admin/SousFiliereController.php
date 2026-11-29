<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\SousFiliere;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SousFiliereController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $this->authorize('gerer-referentiels');

        $sousFilieres = SousFiliere::query()
            ->with('filiere')
            ->orderBy('code')
            ->paginate(15);

        return view('admin.sous-filieres.index', ['sousFilieres' => $sousFilieres]);
    }

    public function create(): View
    {
        $this->authorize('gerer-referentiels');

        return view('admin.sous-filieres.create', $this->donneesFormulaire());
    }

    public function store(Request $requete): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        $donnees = $requete->validate($this->regles($requete), $this->messages());

        SousFiliere::query()->create($donnees);

        return redirect()->route('admin.sous-filieres.index')->with('succes', 'La sous-filière a été créée.');
    }

    public function edit(SousFiliere $sous_filiere): View
    {
        $this->authorize('gerer-referentiels');

        return view('admin.sous-filieres.edit', array_merge(
            $this->donneesFormulaire(),
            ['sousFiliere' => $sous_filiere]
        ));
    }

    public function update(Request $requete, SousFiliere $sous_filiere): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        $donnees = $requete->validate($this->regles($requete, $sous_filiere->id), $this->messages());

        $sous_filiere->update($donnees);

        return redirect()->route('admin.sous-filieres.index')->with('succes', 'La sous-filière a été modifiée.');
    }

    public function destroy(SousFiliere $sous_filiere): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        if ($sous_filiere->pvs()->withTrashed()->exists()) {
            return back()->with('erreur', 'Une sous-filière rattachée à des PV ne peut pas être supprimée : désactivez-la.');
        }

        $sous_filiere->delete();

        return redirect()->route('admin.sous-filieres.index')->with('succes', 'La sous-filière a été supprimée.');
    }

    private function regles(Request $requete, ?int $ignore = null): array
    {
        $codeUnique = Rule::unique('sous_filieres', 'code')
            ->where(fn ($requeteUnique) => $requeteUnique
                ->where('filiere_id', $requete->input('filiere_id'))
                ->whereNull('deleted_at'));

        if ($ignore !== null) {
            $codeUnique->ignore($ignore);
        }

        return [
            'filiere_id' => ['required', 'integer', 'exists:filieres,id'],
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9]+$/', $codeUnique],
            'nom' => ['required', 'string', 'max:255'],
            'actif' => ['boolean'],
        ];
    }

    private function donneesFormulaire(): array
    {
        return [
            'filieres' => Filiere::query()->orderBy('code')->get(),
        ];
    }

    private function messages(): array
    {
        return [
            'filiere_id.required' => 'La filière est obligatoire.',
            'filiere_id.exists' => 'La filière sélectionnée n’existe pas.',
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 20 caractères.',
            'code.regex' => 'Le code doit contenir uniquement des majuscules et des chiffres.',
            'code.unique' => 'Ce code existe déjà pour cette filière.',
            'nom.required' => 'Le nom est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
        ];
    }
}
