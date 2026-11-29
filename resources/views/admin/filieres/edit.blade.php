<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Modifier la filière {{ $filiere->code }}</h2>
    </x-slot>

    @include('admin.filieres._form', [
        'filiere' => $filiere,
        'action' => route('admin.filieres.update', $filiere),
        'methode' => 'PUT',
        'libelle' => 'Enregistrer les modifications',
    ])
</x-app-layout>
