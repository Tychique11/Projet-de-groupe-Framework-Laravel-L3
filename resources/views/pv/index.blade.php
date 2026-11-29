<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Rechercher un PV</h2>
                <p class="mt-2 mb-0 text-muted">Retrouvez les procès-verbaux par année, filière, niveau ou classe.</p>
            </div>
            @can('create', App\Models\Pv::class)
                <x-actions label="Actions de la recherche">
                    <x-bouton :href="route('pv.depot-multiple')" couleur="secondaire">Dépôt multiple</x-bouton>
                    <x-bouton :href="route('pv.create')">Déposer un PV</x-bouton>
                </x-actions>
            @endcan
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
                        <th scope="col">Actions</th>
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
                                        <a class="text-link" href="{{ route('pv.show', $pv) }}">Voir</a>
                                        <a class="text-link" href="{{ route('pv.apercu', $pv) }}" target="_blank" rel="noopener" aria-label="Aperçu du PV {{ $pv->filiere?->code ?? '—' }} {{ $pv->niveau?->code ?? '—' }}">Aperçu</a>
                                        <a class="text-link" href="{{ route('pv.telecharger', $pv) }}">Télécharger</a>
                                    @endcan
                                    @can('update', $pv)
                                        <a class="text-link" href="{{ route('pv.edit', $pv) }}">Modifier</a>
                                    @endcan
                                    @can('delete', $pv)
                                        <x-modal-confirmation
                                            :id="'supprimer-pv-' . $pv->id"
                                            titre="Supprimer ce PV"
                                            message="Le PV sera placé dans la corbeille. Il pourra être restauré par le directeur adjoint."
                                            :action="route('pv.destroy', $pv)"
                                            methode="DELETE"
                                            libelle="Supprimer"
                                            :compact="true"
                                        >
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
