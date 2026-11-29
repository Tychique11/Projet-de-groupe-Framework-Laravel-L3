<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Filières</h2>
                <p class="mt-2 mb-0 text-muted">Codes, cycles et statuts des filières de l'ENEAM.</p>
            </div>
            @can('gerer-referentiels')
                <x-actions label="Actions des filières">
                    <x-bouton :href="route('admin.filieres.create')">Ajouter une filière</x-bouton>
                </x-actions>
            @endcan
        </div>
    </x-slot>

    <section class="card overflow-hidden" aria-labelledby="filieres-titre">
        <h2 id="filieres-titre" class="sr-only">Liste des filières</h2>

        @if ($filieres->isEmpty())
            <x-etat-vide titre="Aucune filière enregistrée" message="Ajoutez une filière pour commencer." icone="referentiels" />
        @else
            <x-tableau label="Liste des filières" min="min-w-[900px]" striped>
                <thead>
                    <tr>
                        <th scope="col">Code</th>
                        <th scope="col">Nom</th>
                        <th scope="col">Département</th>
                        <th scope="col">Cycle</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filieres as $filiere)
                        <tr>
                            <td><span class="badge badge-primary">{{ $filiere->code }}</span></td>
                            <td class="font-medium text-default">{{ $filiere->nom }}</td>
                            <td>{{ $filiere->departement?->nom ?? '—' }}</td>
                            <td><x-badge-statut statut="cycle">{{ $filiere->cycle->libelle() }}</x-badge-statut></td>
                            <td><x-badge-statut :statut="$filiere->actif ? 'actif' : 'inactif'" /></td>
                            <td>
                                @can('gerer-referentiels')
                                    <x-actions compact :label="'Actions pour la filière ' . $filiere->code">
                                        <a class="text-link" href="{{ route('admin.filieres.edit', $filiere) }}">Modifier</a>
                                        <x-modal-confirmation
                                            :id="'supprimer-filiere-' . $filiere->id"
                                            titre="Supprimer cette filière"
                                            message="Une filière rattachée à des PV ne peut pas être supprimée : désactivez-la."
                                            :action="route('admin.filieres.destroy', $filiere)"
                                            methode="DELETE"
                                            libelle="Supprimer"
                                            :compact="true"
                                        >
                                            Supprimer
                                        </x-modal-confirmation>
                                    </x-actions>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tableau>
            <div class="card-footer px-6">
                <x-pagination :paginator="$filieres" />
            </div>
        @endif
    </section>
</x-app-layout>
