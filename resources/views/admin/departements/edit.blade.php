<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Modifier le département {{ $departement->code }}</h2>
    </x-slot>

    @include('admin.departements._form', [
        'departement' => $departement,
        'action' => route('admin.departements.update', $departement),
        'methode' => 'PUT',
        'libelle' => 'Enregistrer les modifications',
    ])
</x-app-layout>
