<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Ajouter une sous-filière</h2>
    </x-slot>

    @include('admin.sous-filieres._form', [
        'sousFiliere' => null,
        'action' => route('admin.sous-filieres.store'),
        'methode' => 'POST',
        'libelle' => 'Créer la sous-filière',
    ])
</x-app-layout>
