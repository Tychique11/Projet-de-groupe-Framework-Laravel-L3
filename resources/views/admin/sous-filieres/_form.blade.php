@php
    $sousFiliere = $sousFiliere ?? null;
    $methode = $methode ?? 'POST';
    $actif = old('actif', $sousFiliere->actif ?? true);
@endphp

<form method="POST" action="{{ $action }}" class="card p-6 sm:p-8">
    @csrf
    @if (strtoupper($methode) !== 'POST')
        @method($methode)
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <x-champ
            name="filiere_id"
            label="Filière"
            type="select"
            :options="$filieres->pluck('nom', 'id')->all()"
            vide="Choisir une filière"
            required
            :valeur="old('filiere_id', $sousFiliere->filiere_id ?? null)"
        />
        <x-champ name="code" label="Code" required :valeur="old('code', $sousFiliere->code ?? null)" aide="Majuscules et chiffres uniquement, sans tiret bas ni tiret." />
        <x-champ name="nom" label="Nom de la sous-filière" required :valeur="old('nom', $sousFiliere->nom ?? null)" />
    </div>

    <div class="mt-6">
        <input type="hidden" name="actif" value="0" />
        <label class="flex items-center gap-2 text-sm text-default">
            <input type="checkbox" name="actif" value="1" class="form-check-input" @checked($actif) />
            Sous-filière active
        </label>
        @error('actif')
            <p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <x-actions label="Actions du formulaire" class="mt-8" bordure>
        <x-bouton :href="route('admin.sous-filieres.index')" couleur="secondaire">
            <x-icone name="fermer" class="size-4" />
            Annuler
        </x-bouton>
        <x-bouton type="submit" couleur="enregistrer">
            <x-icone name="enregistrer" class="size-4" />
            {{ $libelle }}
        </x-bouton>
    </x-actions>
</form>
