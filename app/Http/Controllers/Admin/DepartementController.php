<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use App\Models\Pv;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartementController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $this->authorize('gerer-referentiels');

        $departements = Departement::query()
            ->withCount('filieres')
            ->orderBy('code')
            ->paginate(15);

        return view('admin.departements.index', ['departements' => $departements]);
    }

    public function create(): View
    {
        $this->authorize('gerer-referentiels');

        return view('admin.departements.create');
    }

    public function store(Request $requete): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        $donnees = $requete->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9]+$/', 'unique:departements,code'],
            'nom' => ['required', 'string', 'max:255'],
        ], $this->messages());

        Departement::query()->create($donnees);

        return redirect()->route('admin.departements.index')->with('succes', 'Le département a été créé.');
    }

    public function edit(Departement $departement): View
    {
        $this->authorize('gerer-referentiels');

        return view('admin.departements.edit', ['departement' => $departement]);
    }

    public function update(Request $requete, Departement $departement): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        $donnees = $requete->validate([
            'code' => [
                'required', 'string', 'max:20', 'regex:/^[A-Z0-9]+$/',
                Rule::unique('departements', 'code')->ignore($departement->id),
            ],
            'nom' => ['required', 'string', 'max:255'],
        ], $this->messages());

        $departement->update($donnees);

        return redirect()->route('admin.departements.index')->with('succes', 'Le département a été modifié.');
    }

    public function destroy(Departement $departement): RedirectResponse
    {
        $this->authorize('gerer-referentiels');

        $idsFilieres = $departement->filieres()->pluck('id');

        if (Pv::withTrashed()->whereIn('filiere_id', $idsFilieres)->exists()) {
            return back()->with('erreur', 'Un département utilisé par des PV ne peut pas être supprimé.');
        }

        $departement->delete();

        return redirect()->route('admin.departements.index')->with('succes', 'Le département a été supprimé.');
    }

    private function messages(): array
    {
        return [
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 20 caractères.',
            'code.regex' => 'Le code doit contenir uniquement des majuscules et des chiffres.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'nom.required' => 'Le nom est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
        ];
    }
}
