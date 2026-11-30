<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Sous-filières</h2>
                <p class="mt-2 mb-0 text-muted">Options utilisées dans les noms de fichiers des PV.</p>
            </div>
            @can('gerer-referentiels')
                <x-actions label="Actions des sous-filières">
                    <x-bouton :href="route('admin.sous-filieres.create')">
                        <x-icone name="ajout" class="size-4" />
                        Ajouter une sous-filière
                    </x-bouton>
                </x-actions>
            @endcan
        </div>
    </x-slot>

    <section class="card overflow-hidden" aria-labelledby="sous-filieres-titre">
        <h2 id="sous-filieres-titre" class="sr-only">Liste des sous-filières</h2>

        @if ($sousFilieres->isEmpty())
            <x-etat-vide titre="Aucune sous-filière enregistrée" message="Ajoutez une option si la spécialisation existe." icone="referentiels" />
        @else
            <x-tableau label="Liste des sous-filières" min="min-w-[820px]" striped>
                <thead>
                    <tr>
                        <th scope="col">Code</th>
                        <th scope="col">Nom</th>
                        <th scope="col">Filière</th>
                        <th scope="col">Statut</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sousFilieres as $sousFiliere)
                        <tr>
                            <td><span class="badge badge-primary">{{ $sousFiliere->code }}</span></td>
                            <td class="font-medium text-default">{{ $sousFiliere->nom }}</td>
                            <td>{{ $sousFiliere->filiere?->code ?? '—' }}</td>
                            <td><x-badge-statut :statut="$sousFiliere->actif ? 'actif' : 'inactif'" /></td>
                            <td>
                                @can('gerer-referentiels')
                                    <x-actions compact :label="'Actions pour la sous-filière ' . $sousFiliere->code">
                                        <x-bouton :href="route('admin.sous-filieres.edit', $sousFiliere)" couleur="modifier" :compact="true">
                                            <x-icone name="modifier" class="size-3.5" />
                                            Modifier
                                        </x-bouton>
                                        <x-modal-confirmation
                                            :id="'supprimer-sous-filiere-' . $sousFiliere->id"
                                            titre="Supprimer cette sous-filière"
                                            message="Une sous-filière rattachée à des PV ne peut pas être supprimée : désactivez-la."
                                            :action="route('admin.sous-filieres.destroy', $sousFiliere)"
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
                <x-pagination :paginator="$sousFilieres" />
            </div>
        @endif
    </section>
</x-app-layout>
