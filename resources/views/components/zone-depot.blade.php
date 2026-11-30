@props([
    'name' => 'fichier',
    'label' => 'Fichier',
    'required' => false,
    'accept' => '.pdf,.jpg,.jpeg,.png',
    'aide' => null,
    'zoneId' => null,
    'inputId' => null,
    'boutonId' => null,
])
@php
    $zoneId = $zoneId ?? 'zone-' . $name;
    $inputId = $inputId ?? $name;
    $boutonId = $boutonId ?? 'bouton-' . $name;
@endphp
<div x-data="{
    nom: '',
    taille: '',
    formaterTaille(octets) {
        if (octets < 1024) {
            return octets + ' o';
        }
        if (octets < 1024 * 1024) {
            return (octets / 1024).toFixed(1) + ' Ko';
        }
        return (octets / (1024 * 1024)).toFixed(1) + ' Mo';
    },
    selectionner(fichiers) {
        if (! fichiers || fichiers.length === 0) {
            this.nom = '';
            this.taille = '';
            return;
        }
        const fichier = fichiers[0];
        this.nom = fichier.name;
        this.taille = this.formaterTaille(fichier.size);
    },
    deposerFichier(evenement) {
        const fichier = evenement.dataTransfer.files[0];
        if (! fichier) {
            return;
        }
        const transfert = new DataTransfer();
        transfert.items.add(fichier);
        $refs.fichier.files = transfert.files;
        this.selectionner(transfert.files);
    }
}">
    <label for="{{ $inputId }}" class="block text-sm font-medium text-default">
        {{ $label }}@if ($required)<span class="text-danger" aria-hidden="true"> *</span>@endif
    </label>
    <div
        id="{{ $zoneId }}"
        class="zone-depot mt-1 flex cursor-pointer flex-col items-center justify-center px-6 py-9 text-center"
        role="button"
        tabindex="0"
        aria-label="{{ $required ? 'Glisser-déposer ou parcourir le fichier obligatoire' : 'Glisser-déposer ou parcourir un fichier' }}"
        @click="$refs.fichier.click()"
        @keydown.enter.prevent="$refs.fichier.click()"
        @keydown.space.prevent="$refs.fichier.click()"
        @dragover.prevent="$el.classList.add('zone-depot--active')"
        @dragleave.prevent="$el.classList.remove('zone-depot--active')"
        @drop.prevent="$el.classList.remove('zone-depot--active'); deposerFichier($event)"
    >
        <x-icone name="fichier" class="h-8 w-8 text-muted" />
        <p class="mt-2 mb-1 text-sm font-semibold text-default">Glissez-déposez votre fichier ici</p>
        <p class="mb-0 text-sm text-muted">ou cliquez sur « Parcourir »</p>
        <input
            x-ref="fichier"
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="file"
            accept="{{ $accept }}"
            @required($required)
            @change="selectionner($event.target.files)"
            @click.stop
            class="sr-only"
        >
    </div>
    <div class="mt-3 flex flex-wrap items-center gap-3">
        <x-bouton :id="$boutonId" type="button" couleur="secondaire" @click="$refs.fichier.click()">
            <x-icone name="fichier" class="size-4" />
            Parcourir
        </x-bouton>
        <p class="mb-0 text-sm text-muted" role="status" aria-live="polite" x-text="nom ? nom + ' (' + taille + ')' : 'Aucun fichier sélectionné.'"></p>
    </div>
    @if ($aide)
        <p class="mt-2 text-xs text-muted">{{ $aide }}</p>
    @endif
    @error($name)
        <ul class="mt-2 space-y-1 text-sm text-danger" role="alert">
            <li>{{ $message }}</li>
        </ul>
    @enderror
</div>
