<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Rechercher un PV</h2>
            <p class="mt-2 mb-0 text-muted">Retrouvez les procès-verbaux par année, filière, niveau ou classe.</p>
        </div>
    </x-slot>

    @include('pv._filtres')

    <p class="mb-4 text-sm text-muted">{{ $pvs->total() }} procès-verbal(aux) trouvé(s).</p>

    <section class="card overflow-hidden" aria-labelledby="resultats-titre">
        <h2 id="resultats-titre" class="sr-only">Résultats de la recherche</h2>

        @if ($pvs->isEmpty())
            <x-etat-vide
                titre="Aucun PV ne correspond à ces critères"
                message="Modifiez les critères de recherche ou déposez un nouveau procès-verbal."
                icone="recherche"
            />
        @else
            <x-tableau label="Résultats de la recherche" min="min-w-[1080px]">
                <thead>
                    <tr>
                        <th scope="col">Année</th>
                        <th scope="col">Filière</th>
                        <th scope="col">Sous-filière</th>
                        <th scope="col">Niveau</th>
                        <th scope="col">Classe</th>
                        <th scope="col">Date de délibération</th>
                        <th scope="col">Déposé par</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pvs as $pv)
                        <tr>
                            <td>{{ $pv->anneeAcademique?->libelle ?? '—' }}</td>
                            <td class="font-medium text-default">{{ $pv->filiere?->code ?? '—' }}</td>
                            <td>{{ $pv->sousFiliere?->code ?? '—' }}</td>
                            <td>{{ $pv->niveau?->code ?? '—' }}</td>
                            <td>{{ $pv->groupe ?? 'X' }}</td>
                            <td>{{ $pv->date_deliberation?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ $pv->auteur?->name ?? '—' }}</td>
                            <td>
                                <x-actions compact :label="'Actions pour le PV ' . $pv->id">
                                    @can('view', $pv)
                                        <x-bouton :href="route('pv.show', $pv)" couleur="voir" :compact="true">
                                            <x-icone name="oeil" class="size-3.5" />
                                            Voir
                                        </x-bouton>
                                        <x-bouton :href="route('pv.apercu', $pv)" couleur="apercu" :compact="true" target="_blank" rel="noopener" aria-label="Aperçu du PV {{ $pv->filiere?->code ?? '—' }} {{ $pv->niveau?->code ?? '—' }}">
                                            <x-icone name="fichier" class="size-3.5" />
                                            Aperçu
                                        </x-bouton>
                                        <x-bouton :href="route('pv.telecharger', $pv)" couleur="telecharger" :compact="true">
                                            <x-icone name="telecharger" class="size-3.5" />
                                            Télécharger
                                        </x-bouton>
                                    @endcan
                                    @can('update', $pv)
                                        <x-bouton :href="route('pv.edit', $pv)" couleur="modifier" :compact="true">
                                            <x-icone name="modifier" class="size-3.5" />
                                            Modifier
                                        </x-bouton>
                                    @endcan
                                    @can('delete', $pv)
                                        <x-modal-confirmation
                                            :id="'supprimer-pv-' . $pv->id"
                                            titre="Supprimer ce PV"
                                            message="Le PV sera placé dans la corbeille. Il pourra être restauré par le directeur adjoint."
                                            :action="route('pv.destroy', $pv)"
                                            methode="DELETE"
                                            libelle="Supprimer"
                                            couleur="supprimer"
                                            :compact="true"
                                        >
                                            <x-icone name="corbeille" class="size-3.5" />
                                            Supprimer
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
