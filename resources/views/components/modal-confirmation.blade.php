@props(['id', 'titre' => 'Confirmer', 'message' => 'Cette action est définitive.', 'action', 'methode' => 'POST', 'libelle' => 'Confirmer', 'couleur' => 'danger', 'compact' => false])
@php
    $couleurs = [
        'primaire' => 'btn btn-primary',
        'secondaire' => 'btn btn-outline-neutral',
        'danger' => 'btn btn-danger',
    ];
    $classeBouton = ($couleurs[$couleur] ?? $couleurs['danger']) . ($compact ? ' btn-compact' : '');
@endphp
<div x-data="{ ouvert: false }">
    <button type="button" @click="ouvert = true" {{ $attributes->merge(['class' => $classeBouton]) }}>
        {{ $slot }}
    </button>
    <div x-show="ouvert" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" @click.self="ouvert = false" @keydown.escape.window="ouvert = false">
        <div class="card w-full max-w-md p-6" role="dialog" aria-modal="true" :aria-labelledby="'{{ $id }}-titre'" :aria-describedby="'{{ $id }}-message'">
            <h2 id="{{ $id }}-titre" class="card-title mb-2">{{ $titre }}</h2>
            <p id="{{ $id }}-message" class="card-subtitle mb-0">{{ $message }}</p>
            <form method="POST" action="{{ $action }}">
                @csrf
                @if (strtoupper($methode) !== 'POST')
                    @method($methode)
                @endif
                <x-actions label="Actions de la confirmation" class="mt-6">
                    <x-bouton type="button" couleur="secondaire" @click="ouvert = false">Annuler</x-bouton>
                    <x-bouton type="submit" :couleur="$couleur">{{ $libelle }}</x-bouton>
                </x-actions>
            </form>
        </div>
    </div>
</div>
