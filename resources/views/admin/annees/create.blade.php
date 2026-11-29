<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Ajouter une année académique</h2>
    </x-slot>

    @include('admin.annees._form', [
        'annee' => null,
        'action' => route('admin.annees.store'),
        'methode' => 'POST',
        'libelle' => 'Créer l’année académique',
    ])
</x-app-layout>
