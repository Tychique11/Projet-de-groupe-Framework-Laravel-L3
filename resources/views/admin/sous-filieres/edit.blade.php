<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Modifier la sous-filière {{ $sousFiliere->code }}</h2>
    </x-slot>

    @include('admin.sous-filieres._form', [
        'sousFiliere' => $sousFiliere,
        'action' => route('admin.sous-filieres.update', $sousFiliere),
        'methode' => 'PUT',
        'libelle' => 'Enregistrer les modifications',
    ])
</x-app-layout>
