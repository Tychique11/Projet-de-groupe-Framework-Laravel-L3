<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Modifier l’année académique {{ $annee->libelle }}</h2>
    </x-slot>

    @include('admin.annees._form', [
        'annee' => $annee,
        'action' => route('admin.annees.update', $annee),
        'methode' => 'PUT',
        'libelle' => 'Enregistrer les modifications',
    ])
</x-app-layout>
