<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Compte de {{ $utilisateur->name }}</h2>
        <p class="mt-2 mb-0 text-muted">Détail du compte et des filières auxquelles il donne accès.</p>
    </x-slot>

    <div class="grid gap-4 xl:grid-cols-2">
        <x-carte titre="Informations du compte" sous-titre="Identité et état du compte">
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Nom complet</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $utilisateur->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Adresse e-mail</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $utilisateur->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Téléphone</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $utilisateur->telephone ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Rôle</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $utilisateur->role?->libelle() ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Statut</dt>
                    <dd class="mt-1 mb-0"><x-badge-statut :statut="$utilisateur->is_active ? 'actif' : 'inactif'" /></dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Créé le</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $utilisateur->created_at?->format('d/m/Y à H:i') ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Créé par</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $utilisateur->createur?->name ?? '—' }}</dd>
                </div>
            </dl>
        </x-carte>

        <x-carte titre="Filières affectées" sous-titre="Périmètre de consultation des PV">
            @forelse ($utilisateur->filieres as $filiere)
                <ul class="mt-5 space-y-2">
                    <li class="flex items-center justify-between gap-3 rounded-lg border border-default px-4 py-3">
                        <span class="text-sm font-medium text-default">{{ $filiere->code }} — {{ $filiere->nom }}</span>
                        <x-badge-statut :statut="$filiere->actif ? 'actif' : 'inactif'" />
                    </li>
                </ul>
            @empty
                <p class="mt-5 mb-0 text-sm text-muted">Aucune filière affectée. Toutes les filières sont accessibles.</p>
            @endforelse
        </x-carte>
    </div>

    @can('gerer-utilisateurs')
        <x-actions label="Actions du compte" class="mt-6">
            <x-bouton :href="route('admin.utilisateurs.index')" couleur="secondaire">
                <x-icone name="chevron" class="size-4" />
                Retour à la liste
            </x-bouton>
            @if ($utilisateur->trashed())
                <x-modal-confirmation
                    :id="'restaurer-utilisateur-show-' . $utilisateur->id"
                    titre="Restaurer ce compte"
                    message="Le compte sera à nouveau actif s'il n'était pas désactivé avant sa suppression."
                    :action="route('admin.utilisateurs.restaurer', $utilisateur->id)"
                    methode="PATCH"
                    libelle="Restaurer"
                    couleur="restaurer"
                    :compact="true"
                >
                    <x-icone name="restaurer" class="size-4" />
                    Restaurer
                </x-modal-confirmation>
            @elseif ($utilisateur->id !== auth()->id())
                <x-modal-confirmation
                    :id="'basculer-utilisateur-show-' . $utilisateur->id"
                    titre="{{ $utilisateur->is_active ? 'Désactiver ce compte' : 'Activer ce compte' }}"
                    message="Désactiver un compte conserve ses PV et empêche toute connexion."
                    :action="route('admin.utilisateurs.basculer', $utilisateur)"
                    methode="PATCH"
                    libelle="{{ $utilisateur->is_active ? 'Désactiver' : 'Activer' }}"
                    :couleur="$utilisateur->is_active ? 'desactiver' : 'activer'"
                    :compact="true"
                >
                    @if ($utilisateur->is_active)
                        <x-icone name="oeil-barre" class="size-4" />
                        Désactiver
                    @else
                        <x-icone name="restaurer" class="size-4" />
                        Activer
                    @endif
                </x-modal-confirmation>
                <x-modal-confirmation
                    :id="'supprimer-utilisateur-show-' . $utilisateur->id"
                    titre="Supprimer ce compte"
                    message="Les PV de ce compte restent conservés. Préférez la désactivation."
                    :action="route('admin.utilisateurs.destroy', $utilisateur)"
                    methode="DELETE"
                    libelle="Supprimer"
                    couleur="supprimer"
                    :compact="true"
                >
                    <x-icone name="corbeille" class="size-4" />
                    Supprimer
                </x-modal-confirmation>
            @endif
            <x-bouton :href="route('admin.utilisateurs.edit', $utilisateur)" couleur="modifier">
                <x-icone name="modifier" class="size-4" />
                Modifier le compte
            </x-bouton>
        </x-actions>
    @endcan
</x-app-layout>
