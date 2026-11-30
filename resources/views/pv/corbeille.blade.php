<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">PV supprimés</h2>
                <p class="mt-2 mb-0 text-muted">Les procès-verbaux supprimés sont conservés et peuvent être restaurés.</p>
            </div>
            <x-actions label="Actions de la corbeille">
                <x-bouton :href="route('pv.index')" couleur="secondaire">
                    <x-icone name="chevron" class="size-4" />
                    Retour à la liste
                </x-bouton>
            </x-actions>
        </div>
    </x-slot>

    <section class="card overflow-hidden" aria-labelledby="corbeille-titre">
        <h2 id="corbeille-titre" class="sr-only">Liste des PV supprimés</h2>

        @if ($pvs->isEmpty())
            <x-etat-vide
                titre="La corbeille est vide"
                message="Aucun procès-verbal supprimé pour le moment."
                icone="corbeille"
            />
        @else
            <x-tableau label="Liste des procès-verbaux supprimés" min="min-w-[960px]">
                <thead>
                    <tr>
                        <th scope="col">Filière</th>
                        <th scope="col">Niveau</th>
                        <th scope="col">Classe</th>
                        <th scope="col">Année</th>
                        <th scope="col">Supprimé par</th>
                        <th scope="col">Supprimé le</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pvs as $pv)
                        <tr>
                            <td class="font-medium text-default">{{ $pv->filiere?->code ?? '—' }}</td>
                            <td>{{ $pv->niveau?->code ?? '—' }}</td>
                            <td>{{ $pv->groupe ?? 'X' }}</td>
                            <td>{{ $pv->anneeAcademique?->libelle ?? '—' }}</td>
                            <td>{{ $pv->suppresseur?->name ?? '—' }}</td>
                            <td>{{ $pv->deleted_at?->format('d/m/Y à H:i') ?? '—' }}</td>
                            <td>
                                <x-actions compact :label="'Actions pour le PV supprimé ' . $pv->id">
                                    @can('voir-corbeille')
                                        <x-modal-confirmation
                                            :id="'restaurer-pv-' . $pv->id"
                                            titre="Restaurer ce PV"
                                            message="Le PV sera à nouveau actif et pourra être recherché et téléchargé."
                                            :action="route('pv.restaurer', $pv->id)"
                                            methode="PATCH"
                                            libelle="Restaurer"
                                            couleur="restaurer"
                                            :compact="true"
                                        >
                                            <x-icone name="restaurer" class="size-3.5" />
                                            Restaurer
                                        </x-modal-confirmation>
                                    @endcan
                                </x-actions>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tableau>
            <div class="card-footer px-6">
                <x-pagination :paginator="$pvs" />
            </div>
        @endif
    </section>
</x-app-layout>
