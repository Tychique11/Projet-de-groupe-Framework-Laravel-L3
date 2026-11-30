<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Années académiques</h2>
                <p class="mt-2 mb-0 text-muted">Périodes couvertes par les procès-verbaux.</p>
            </div>
            @can('gerer-referentiels')
                <x-actions label="Actions des années académiques">
                    <x-bouton :href="route('admin.annees.create')">
                        <x-icone name="ajout" class="size-4" />
                        Ajouter une année
                    </x-bouton>
                </x-actions>
            @endcan
        </div>
    </x-slot>

    <section class="card overflow-hidden" aria-labelledby="annees-titre">
        <h2 id="annees-titre" class="sr-only">Liste des années académiques</h2>

        @if ($annees->isEmpty())
            <x-etat-vide titre="Aucune année académique enregistrée" message="Ajoutez une année pour commencer." icone="pv" />
        @else
            <x-tableau label="Liste des années académiques" min="min-w-[760px]" striped>
                <thead>
                    <tr>
                        <th scope="col">Libellé</th>
                        <th scope="col">Début</th>
                        <th scope="col">Fin</th>
                        <th scope="col">PV</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($annees as $annee)
                        <tr>
                            <td><span class="badge badge-secondary">{{ $annee->libelle }}</span></td>
                            <td>{{ $annee->annee_debut }}</td>
                            <td>{{ $annee->annee_fin }}</td>
                            <td>{{ $annee->pvs_count }}</td>
                            <td>
                                @can('gerer-referentiels')
                                    <x-actions compact :label="'Actions pour l’année ' . $annee->libelle">
                                        <x-bouton :href="route('admin.annees.edit', $annee)" couleur="modifier" :compact="true">
                                            <x-icone name="modifier" class="size-3.5" />
                                            Modifier
                                        </x-bouton>
                                        <x-modal-confirmation
                                            :id="'supprimer-annee-' . $annee->id"
                                            titre="Supprimer cette année"
                                            message="Une année utilisée par des PV ne peut pas être supprimée."
                                            :action="route('admin.annees.destroy', $annee)"
                                            methode="DELETE"
                                            libelle="Supprimer"
                                            couleur="supprimer"
                                            :compact="true"
                                        >
                                            <x-icone name="corbeille" class="size-3.5" />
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
                <x-pagination :paginator="$annees" />
            </div>
        @endif
    </section>
</x-app-layout>
