<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Modifier le procès-verbal</h2>
                <p class="mt-2 mb-0 text-muted">Corrigez l'identification ou remplacez le document si nécessaire.</p>
            </div>
            <x-actions label="Actions de la modification">
                <x-bouton :href="route('pv.show', $pv)" couleur="voir">
                    <x-icone name="oeil" class="size-4" />
                    Voir le PV
                </x-bouton>
            </x-actions>
        </div>
    </x-slot>

    @include('pv._form', [
        'pv' => $pv,
        'annees' => $annees,
        'filieres' => $filieres,
        'niveaux' => $niveaux,
        'groupes' => $groupes,
        'action' => route('pv.update', $pv),
        'methode' => 'PUT',
        'libelle' => 'Enregistrer',
    ])
</x-app-layout>
