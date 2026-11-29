@php
    $filiere = $filiere ?? null;
    $methode = $methode ?? 'POST';
    $actif = old('actif', $filiere->actif ?? true);
@endphp

<form method="POST" action="{{ $action }}" class="card p-6 sm:p-8">
    @csrf
    @if (strtoupper($methode) !== 'POST')
        @method($methode)
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <x-champ
            name="departement_id"
            label="Département"
            type="select"
            :options="$departements->pluck('nom', 'id')->all()"
            vide="Choisir un département"
            required
            :valeur="old('departement_id', $filiere->departement_id ?? null)"
        />
        <x-champ name="code" label="Code" required :valeur="old('code', $filiere->code ?? null)" aide="Majuscules et chiffres uniquement, sans tiret bas ni tiret." />
        <x-champ name="nom" label="Nom de la filière" required :valeur="old('nom', $filiere->nom ?? null)" />
        <x-champ
            name="cycle"
            label="Cycle"
            type="select"
            :options="array_column($cycles, 'libelle', 'value')"
            vide="Choisir un cycle"
            required
            :valeur="old('cycle', $filiere?->cycle?->value ?? null)"
        />
        <x-champ name="annee_debut" label="Année de début (si fermée)" type="number" :valeur="old('annee_debut', $filiere->annee_debut ?? null)" min="1900" max="2100" />
        <x-champ name="annee_fin" label="Année de fin (si fermée)" type="number" :valeur="old('annee_fin', $filiere->annee_fin ?? null)" min="1900" max="2100" />
    </div>

    <div class="mt-6">
        <input type="hidden" name="actif" value="0" />
        <label class="flex items-center gap-2 text-sm text-default">
            <input type="checkbox" name="actif" value="1" class="form-check-input" @checked($actif) />
            Filière active
        </label>
        @error('actif')
            <p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <x-actions label="Actions du formulaire" class="mt-8" bordure>
        <x-bouton :href="route('admin.filieres.index')" couleur="secondaire">Annuler</x-bouton>
        <x-bouton type="submit">{{ $libelle }}</x-bouton>
    </x-actions>
</form>
