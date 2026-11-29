<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Ajouter un département</h2>
    </x-slot>

    @include('admin.departements._form', [
        'departement' => null,
        'action' => route('admin.departements.store'),
        'methode' => 'POST',
        'libelle' => 'Créer le département',
    ])
</x-app-layout>
