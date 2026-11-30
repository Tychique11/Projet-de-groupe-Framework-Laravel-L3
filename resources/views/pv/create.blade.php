<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Déposer un procès-verbal</h2>
                <p class="mt-2 mb-0 text-muted">Renseignez l'identification et joignez le document de délibération.</p>
            </div>
            <x-actions label="Actions du dépôt">
                <x-bouton :href="route('pv.depot-multiple')" couleur="secondaire">
                    <x-icone name="fichier" class="size-4" />
                    Dépôt multiple
                </x-bouton>
            </x-actions>
        </div>
    </x-slot>

    @include('pv._form', [
        'pv' => null,
        'annees' => $annees,
        'filieres' => $filieres,
        'niveaux' => $niveaux,
        'groupes' => $groupes,
        'action' => route('pv.store'),
        'methode' => 'POST',
        'libelle' => 'Enregistrer',
    ])
</x-app-layout>
