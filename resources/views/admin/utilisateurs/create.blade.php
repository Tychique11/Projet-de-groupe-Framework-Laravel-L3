<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Créer un compte utilisateur</h2>
    </x-slot>

    @include('admin.utilisateurs._form', [
        'utilisateur' => null,
        'action' => route('admin.utilisateurs.store'),
        'methode' => 'POST',
        'libelle' => 'Créer le compte',
    ])
</x-app-layout>
