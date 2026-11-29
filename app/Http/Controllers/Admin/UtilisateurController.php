<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleNom;
use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UtilisateurController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $this->authorize('gerer-utilisateurs');

        $utilisateurs = User::query()
            ->with('filieres')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.utilisateurs.index', ['utilisateurs' => $utilisateurs]);
    }

    public function create(): View
    {
        $this->authorize('gerer-utilisateurs');

        return view('admin.utilisateurs.create', ['filieres' => $this->filieres()]);
    }

    public function store(Request $requete): RedirectResponse
    {
        $this->authorize('gerer-utilisateurs');

        $donnees = $requete->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'filieres' => ['required', 'array', 'min:1'],
            'filieres.*' => ['integer', 'exists:filieres,id'],
        ], $this->messages());

        $utilisateur = User::query()->create([
            'name' => $donnees['name'],
            'email' => $donnees['email'],
            'password' => $donnees['password'],
            'telephone' => $donnees['telephone'] ?? null,
            'role' => RoleNom::ChefDepartement,
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        $utilisateur->filieres()->sync($donnees['filieres']);

        $this->journaliser($utilisateur, 'compte_cree', 'Compte chef de département créé.');

        return redirect()->route('admin.utilisateurs.index')->with('succes', 'Le compte a été créé.');
    }

    public function show(User $utilisateur): View
    {
        $this->authorize('gerer-utilisateurs');

        return view('admin.utilisateurs.show', [
            'utilisateur' => $utilisateur->load(['filieres', 'createur']),
        ]);
    }

    public function edit(User $utilisateur): View
    {
        $this->authorize('gerer-utilisateurs');
        $this->verifierModifiable($utilisateur);

        return view('admin.utilisateurs.edit', [
            'utilisateur' => $utilisateur->load('filieres'),
            'filieres' => $this->filieres(),
        ]);
    }

    public function update(Request $requete, User $utilisateur): RedirectResponse
    {
        $this->authorize('gerer-utilisateurs');
        $this->verifierModifiable($utilisateur);

        $donnees = $requete->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($utilisateur->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'filieres' => ['required', 'array', 'min:1'],
            'filieres.*' => ['integer', 'exists:filieres,id'],
        ], $this->messages());

        $attributs = [
            'name' => $donnees['name'],
            'email' => $donnees['email'],
            'telephone' => $donnees['telephone'] ?? null,
        ];

        if (! empty($donnees['password'])) {
            $attributs['password'] = $donnees['password'];
        }

        $anciennesFilieres = $utilisateur->filieres()->pluck('filieres.id')->all();

        $utilisateur->update($attributs);
        $utilisateur->filieres()->sync($donnees['filieres']);

        $nouvellesFilieres = $utilisateur->filieres()->pluck('filieres.id')->all();

        $this->journaliser($utilisateur, 'compte_modifie', 'Compte chef de département modifié.');

        if ($anciennesFilieres !== $nouvellesFilieres) {
            $this->journaliser($utilisateur, 'filieres_modifiees', 'Filières affectées modifiées.', [
                'avant' => $anciennesFilieres,
                'apres' => $nouvellesFilieres,
            ]);
        }

        return redirect()->route('admin.utilisateurs.index')->with('succes', 'Le compte a été modifié.');
    }

    public function destroy(User $utilisateur): RedirectResponse
    {
        $this->authorize('gerer-utilisateurs');
        $this->verifierModifiable($utilisateur);

        $utilisateur->delete();

        $this->journaliser($utilisateur, 'compte_supprime', 'Compte chef de département supprimé (conservation des PV).');

        return redirect()->route('admin.utilisateurs.index')->with('succes', 'Le compte a été supprimé. Ses PV sont conservés.');
    }

    public function basculer(User $utilisateur): RedirectResponse
    {
        $this->authorize('gerer-utilisateurs');
        $this->verifierModifiable($utilisateur);

        $etatAvant = $utilisateur->is_active;
        $utilisateur->is_active = ! $etatAvant;
        $utilisateur->save();

        $this->journaliser($utilisateur, 'compte_bascule', 'État du compte modifié.', [
            'avant' => $etatAvant,
            'apres' => $utilisateur->is_active,
        ]);

        return back()->with('succes', $utilisateur->is_active
            ? 'Le compte a été activé.'
            : 'Le compte a été désactivé.');
    }

    public function restaurer(int $id): RedirectResponse
    {
        $this->authorize('gerer-utilisateurs');

        $utilisateur = User::onlyTrashed()->findOrFail($id);

        if ($utilisateur->estDa()) {
            abort(403, 'Le compte du directeur adjoint ne peut pas être restauré ici.');
        }

        $utilisateur->restore();

        $this->journaliser($utilisateur, 'compte_restaure', 'Compte chef de département restauré.');

        return back()->with('succes', 'Le compte a été restauré.');
    }

    private function filieres()
    {
        return Filiere::query()
            ->where('actif', true)
            ->orderBy('code')
            ->get(['id', 'code', 'nom', 'cycle']);
    }

    private function verifierModifiable(User $utilisateur): void
    {
        if ($utilisateur->estDa()) {
            abort(403, 'Le compte du directeur adjoint ne peut pas être modifié.');
        }
    }

    private function journaliser(User $utilisateur, string $evenement, string $description, ?array $proprietes = null): void
    {
        $journal = activity('utilisateur')
            ->performedOn($utilisateur)
            ->causedBy(auth()->user())
            ->event($evenement);

        if ($proprietes !== null) {
            $journal->withProperties($proprietes);
        }

        $journal->log($description);
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail est invalide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'telephone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères.',
            'filieres.required' => 'Au moins une filière doit être affectée.',
            'filieres.min' => 'Au moins une filière doit être affectée.',
            'filieres.*.integer' => 'Une filière affectée est invalide.',
            'filieres.*.exists' => 'Une filière affectée n’existe pas.',
        ];
    }
}
