@php
    $departement = $departement ?? null;
    $methode = $methode ?? 'POST';
@endphp

<form method="POST" action="{{ $action }}" class="card p-6 sm:p-8">
    @csrf
    @if (strtoupper($methode) !== 'POST')
        @method($methode)
    @endif

    <div class="grid gap-6 sm:grid-cols-2">
        <x-champ name="code" label="Code" required :valeur="old('code', $departement->code ?? null)" aide="Majuscules et chiffres uniquement, sans tiret bas ni tiret." />
        <x-champ name="nom" label="Nom du département" required :valeur="old('nom', $departement->nom ?? null)" />
    </div>

    <x-actions label="Actions du formulaire" class="mt-8" bordure>
        <x-bouton :href="route('admin.departements.index')" couleur="secondaire">Annuler</x-bouton>
        <x-bouton type="submit">{{ $libelle }}</x-bouton>
    </x-actions>
</form>
