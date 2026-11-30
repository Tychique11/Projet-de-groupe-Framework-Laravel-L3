<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Modifier le compte de {{ $utilisateur->name }}</h2>
            </div>
            <x-actions label="Actions de la modification">
                <x-bouton :href="route('admin.utilisateurs.show', $utilisateur)" couleur="voir">
                    <x-icone name="oeil" class="size-4" />
                    Voir le compte
                </x-bouton>
            </x-actions>
        </div>
    </x-slot>

    @include('admin.utilisateurs._form', [
        'utilisateur' => $utilisateur,
        'action' => route('admin.utilisateurs.update', $utilisateur),
        'methode' => 'PUT',
        'libelle' => 'Enregistrer les modifications',
    ])
</x-app-layout>
