<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <div class="mb-3 flex flex-wrap items-center gap-2">
                    @if ($pv->filiere?->cycle)
                        <x-badge-statut statut="cycle">{{ $pv->filiere->cycle->libelle() }}</x-badge-statut>
                    @endif
                    @if ($pv->anneeAcademique)
                        <x-badge-statut statut="annee">{{ $pv->anneeAcademique->libelle }}</x-badge-statut>
                    @endif
                </div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">
                    PV {{ $pv->filiere?->code ?? '—' }} {{ $pv->niveau?->code ?? '—' }} {{ $pv->groupe ?? 'X' }}
                </h2>
                <p class="mt-2 mb-0 text-muted">{{ $pv->fichier_nom_original }} · {{ $pv->fichier_taille_lisible }}</p>
            </div>
            <x-actions label="Actions du PV">
                <x-bouton :href="route('pv.index')" couleur="secondaire">
                    <x-icone name="chevron" class="size-4" />
                    Retour à la liste
                </x-bouton>
                @can('update', $pv)
                    <x-bouton :href="route('pv.edit', $pv)" couleur="modifier">
                        <x-icone name="modifier" class="size-4" />
                        Modifier
                    </x-bouton>
                @endcan
                @can('delete', $pv)
                    <x-modal-confirmation
                        id="supprimer-pv"
                        titre="Supprimer ce PV"
                        message="Le PV sera placé dans la corbeille. Il pourra être restauré par le directeur adjoint."
                        :action="route('pv.destroy', $pv)"
                        methode="DELETE"
                        libelle="Supprimer"
                        couleur="supprimer"
                    >
                        <x-icone name="corbeille" class="size-4" />
                        Supprimer
                    </x-modal-confirmation>
                @endcan
                <x-bouton :href="route('pv.telecharger', $pv)" couleur="telecharger">
                    <x-icone name="telecharger" class="size-4" />
                    Télécharger
                </x-bouton>
            </x-actions>
        </div>
    </x-slot>

    <div class="grid gap-4 xl:grid-cols-[1fr_2fr]">
        <x-carte titre="Informations" sous-titre="Métadonnées du procès-verbal">
            <dl class="mt-6 grid gap-x-6 gap-y-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Date de délibération</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $pv->date_deliberation?->format('d/m/Y') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Année académique</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $pv->anneeAcademique?->libelle ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Filière</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $pv->filiere?->nom ?? '—' }} ({{ $pv->filiere?->code ?? '—' }})</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Sous-filière</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $pv->sousFiliere?->nom ?? 'Aucune' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Niveau</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $pv->niveau?->libelle ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Classe</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $pv->groupe ?? 'X' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Déposé par et le</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">
                        {{ $pv->auteur?->name ?? '—' }}
                        @if ($pv->created_at)
                            <span class="text-muted">le {{ $pv->created_at->format('d/m/Y à H:i') }}</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Modifié par et le</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">
                        {{ $pv->modificateur?->name ?? '—' }}
                        @if ($pv->updated_at && ! $pv->updated_at->equalTo($pv->created_at))
                            <span class="text-muted">le {{ $pv->updated_at->format('d/m/Y à H:i') }}</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Taille</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $pv->fichier_taille_lisible }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-muted">Observations</dt>
                    <dd class="mt-1 mb-0 text-sm text-default">{{ $pv->observations ?: 'Aucune observation.' }}</dd>
                </div>
            </dl>
        </x-carte>

        <section class="card overflow-hidden" aria-labelledby="apercu-titre">
            <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-5 sm:px-6">
                <h3 id="apercu-titre" class="card-title mb-0">Aperçu du document</h3>
                <span class="badge badge-secondary">{{ strtoupper(pathinfo($pv->fichier_nom_original, PATHINFO_EXTENSION)) }}</span>
            </div>
            <div class="border-t border-default bg-muted p-4">
                @if (str_starts_with((string) $pv->fichier_mime, 'image/'))
                    <img src="{{ route('pv.apercu', $pv) }}" alt="Aperçu du procès-verbal {{ $pv->fichier_nom_original }}" class="mx-auto max-h-[70vh] w-auto rounded-lg shadow">
                @else
                    <iframe src="{{ route('pv.apercu', $pv) }}" title="Aperçu du procès-verbal {{ $pv->fichier_nom_original }}" class="h-[70vh] w-full rounded-lg bg-default"></iframe>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>
