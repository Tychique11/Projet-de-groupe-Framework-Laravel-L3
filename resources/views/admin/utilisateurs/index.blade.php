<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Utilisateurs</h2>
                <p class="mt-2 mb-0 text-muted">Les comptes sont créés et gérés par le directeur adjoint.</p>
            </div>
            @can('gerer-utilisateurs')
                <x-actions label="Actions des utilisateurs">
                    <x-bouton :href="route('admin.utilisateurs.create')">
                        <x-icone name="ajout" class="size-4" />
                        Créer un compte
                    </x-bouton>
                </x-actions>
            @endcan
        </div>
    </x-slot>

    <section class="card overflow-hidden" aria-labelledby="utilisateurs-titre">
        <h2 id="utilisateurs-titre" class="sr-only">Liste des utilisateurs</h2>

        @if ($utilisateurs->isEmpty())
            <x-etat-vide titre="Aucun utilisateur enregistré" message="Créez un compte pour commencer." icone="utilisateurs" />
        @else
            <x-tableau label="Liste des utilisateurs" min="min-w-[1080px]" striped>
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">E-mail</th>
                        <th scope="col">Filières</th>
                        <th scope="col">Rôle</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Créé le</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($utilisateurs as $utilisateur)
                        <tr>
                            <td class="font-medium text-default">{{ $utilisateur->name }}</td>
                            <td>{{ $utilisateur->email }}</td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($utilisateur->filieres as $filiere)
                                        <span class="badge badge-primary">{{ $filiere->code }}</span>
                                    @empty
                                        <span class="text-muted">Toutes les filières</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>{{ $utilisateur->role?->libelle() ?? '—' }}</td>
                            <td>
                                @if ($utilisateur->trashed())
                                    <x-badge-statut statut="supprime" />
                                @else
                                    <x-badge-statut :statut="$utilisateur->is_active ? 'actif' : 'inactif'" />
                                @endif
                            </td>
                            <td>{{ $utilisateur->created_at?->format('d/m/Y') ?? '—' }}</td>
                            <td>
                                @can('gerer-utilisateurs')
                                    <x-actions compact :label="'Actions pour le compte ' . $utilisateur->name">
                                    <x-bouton :href="route('admin.utilisateurs.show', $utilisateur)" couleur="voir" :compact="true">
                                        <x-icone name="oeil" class="size-3.5" />
                                        Détail
                                    </x-bouton>
                                    <x-bouton :href="route('admin.utilisateurs.edit', $utilisateur)" couleur="modifier" :compact="true">
                                        <x-icone name="modifier" class="size-3.5" />
                                        Modifier
                                    </x-bouton>
                                    @if ($utilisateur->trashed())
                                        <x-modal-confirmation
                                            :id="'restaurer-utilisateur-' . $utilisateur->id"
                                            titre="Restaurer ce compte"
                                            message="Le compte sera à nouveau actif s'il n'était pas désactivé avant sa suppression."
                                            :action="route('admin.utilisateurs.restaurer', $utilisateur->id)"
                                            methode="PATCH"
                                            libelle="Restaurer"
                                            couleur="restaurer"
                                            :compact="true"
                                        >
                                            <x-icone name="restaurer" class="size-3.5" />
                                            Restaurer
                                        </x-modal-confirmation>
                                    @else
                                        <x-modal-confirmation
                                            :id="'basculer-utilisateur-' . $utilisateur->id"
                                            titre="{{ $utilisateur->is_active ? 'Désactiver ce compte' : 'Activer ce compte' }}"
                                            message="Désactiver un compte conserve ses PV et empêche toute connexion."
                                            :action="route('admin.utilisateurs.basculer', $utilisateur)"
                                            methode="PATCH"
                                            libelle="{{ $utilisateur->is_active ? 'Désactiver' : 'Activer' }}"
                                            :couleur="$utilisateur->is_active ? 'desactiver' : 'activer'"
                                            :compact="true"
                                        >
                                            @if ($utilisateur->is_active)
                                                <x-icone name="oeil-barre" class="size-3.5" />
                                                Désactiver
                                            @else
                                                <x-icone name="restaurer" class="size-3.5" />
                                                Activer
                                            @endif
                                        </x-modal-confirmation>
                                        <x-modal-confirmation
                                            :id="'supprimer-utilisateur-' . $utilisateur->id"
                                            titre="Supprimer ce compte"
                                            message="Les PV de ce compte restent conservés. Préférez la désactivation."
                                            :action="route('admin.utilisateurs.destroy', $utilisateur)"
                                            methode="DELETE"
                                            libelle="Supprimer"
                                            couleur="supprimer"
                                            :compact="true"
                                        >
                                            <x-icone name="corbeille" class="size-3.5" />
                                            Supprimer
                                        </x-modal-confirmation>
                                    @endif
                                    </x-actions>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tableau>
            <div class="card-footer px-6">
                <x-pagination :paginator="$utilisateurs" />
            </div>
        @endif
    </section>
</x-app-layout>
