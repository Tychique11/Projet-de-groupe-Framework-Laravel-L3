<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Départements</h2>
                <p class="mt-2 mb-0 text-muted">Structures de rattachement des filières.</p>
            </div>
            @can('gerer-referentiels')
                <x-actions label="Actions des départements">
                    <x-bouton :href="route('admin.departements.create')">Ajouter un département</x-bouton>
                </x-actions>
            @endcan
        </div>
    </x-slot>

    <section class="card overflow-hidden" aria-labelledby="departements-titre">
        <h2 id="departements-titre" class="sr-only">Liste des départements</h2>

        @if ($departements->isEmpty())
            <x-etat-vide titre="Aucun département enregistré" message="Ajoutez un département pour commencer." icone="referentiels" />
        @else
            <x-tableau label="Liste des départements" min="min-w-[720px]" striped>
                <thead>
                    <tr>
                        <th scope="col">Code</th>
                        <th scope="col">Nom</th>
                        <th scope="col">Filières</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($departements as $departement)
                        <tr>
                            <td><span class="badge badge-primary">{{ $departement->code }}</span></td>
                            <td class="font-medium text-default">{{ $departement->nom }}</td>
                            <td>{{ $departement->filieres_count }}</td>
                            <td>
                                @can('gerer-referentiels')
                                    <x-actions compact :label="'Actions pour le département ' . $departement->code">
                                        <a class="text-link" href="{{ route('admin.departements.edit', $departement) }}">Modifier</a>
                                        <x-modal-confirmation
                                            :id="'supprimer-departement-' . $departement->id"
                                            titre="Supprimer ce département"
                                            message="Un département utilisé par des PV ne peut pas être supprimé."
                                            :action="route('admin.departements.destroy', $departement)"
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
                <x-pagination :paginator="$departements" />
            </div>
        @endif
    </section>
</x-app-layout>
