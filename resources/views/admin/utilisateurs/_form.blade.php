@php
    $utilisateur = $utilisateur ?? null;
    $filieres = $filieres ?? collect();
    $methode = $methode ?? 'POST';
    $affectees = $utilisateur ? $utilisateur->filieres->pluck('id')->all() : [];
    $anciennes = old('filieres', $affectees);
    $anciennes = is_array($anciennes) ? array_map('intval', $anciennes) : [];
@endphp

<form method="POST" action="{{ $action }}" class="card p-6 sm:p-8">
    @csrf
    @if (strtoupper($methode) !== 'POST')
        @method($methode)
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <x-champ name="name" label="Nom complet" required :valeur="old('name', $utilisateur->name ?? null)" />
        <x-champ name="email" label="Adresse e-mail" type="email" required :valeur="old('email', $utilisateur->email ?? null)" />
        <x-champ name="telephone" label="Téléphone" :valeur="old('telephone', $utilisateur->telephone ?? null)" />
        <x-champ
            name="password"
            :label="$utilisateur ? 'Nouveau mot de passe (facultatif)' : 'Mot de passe'"
            type="password"
            :required="! $utilisateur"
            aide="Au moins 8 caractères, avec majuscule, minuscule, chiffre et caractère spécial."
        />
        <x-champ
            name="password_confirmation"
            :label="$utilisateur ? 'Confirmer le nouveau mot de passe' : 'Confirmer le mot de passe'"
            type="password"
            :required="! $utilisateur"
        />
    </div>

    <fieldset class="mt-8 border-t border-default pt-6">
        <legend class="card-title text-base">Filières affectées</legend>
        <p class="card-subtitle mb-4">Un chef de département ne voit que les PV des filières cochées. Au moins une filière est obligatoire.</p>

        @foreach ($filieres->groupBy('departement_id') as $groupe)
            @php($premiere = $groupe->first())
            <details class="mb-3 rounded-lg border border-default" @if ($loop->first) open @endif>
                <summary class="cursor-pointer px-4 py-3 text-sm font-semibold text-default focus:outline-none focus:ring-2 focus:ring-primary">
                    {{ $premiere->departement?->nom ?? 'Sans département' }}
                </summary>
                <div class="grid gap-2 border-t border-default px-4 py-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($groupe as $filiere)
                        <label class="flex items-center gap-2 text-sm text-default">
                            <input type="checkbox" name="filieres[]" value="{{ $filiere->id }}" class="form-check-input" @checked(in_array($filiere->id, $anciennes, true)) />
                            {{ $filiere->code }} — {{ $filiere->nom }}
                        </label>
                    @endforeach
                </div>
            </details>
        @endforeach

        @error('filieres')
            <p class="mt-2 text-sm text-danger" role="alert">{{ $message }}</p>
        @enderror
        @error('filieres.*')
            <p class="mt-2 text-sm text-danger" role="alert">{{ $message }}</p>
        @enderror
    </fieldset>

    <x-actions label="Actions du formulaire" class="mt-8" bordure>
        <x-bouton :href="route('admin.utilisateurs.index')" couleur="secondaire">Annuler</x-bouton>
        <x-bouton type="submit">{{ $libelle }}</x-bouton>
    </x-actions>
</form>
