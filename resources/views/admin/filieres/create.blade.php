<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Ajouter une filière</h2>
    </x-slot>

    @include('admin.filieres._form', [
        'filiere' => null,
        'action' => route('admin.filieres.store'),
        'methode' => 'POST',
        'libelle' => 'Créer la filière',
    ])
</x-app-layout>
