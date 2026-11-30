<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Tableau de bord</h2>
        <p class="mt-2 mb-0 text-muted">Vue d'ensemble des procès-verbaux de délibération.</p>
    </x-slot>

    <section class="bandeau-bienvenue mb-4 p-6 sm:p-8" aria-labelledby="bienvenue-titre">
        <div class="flex flex-wrap items-center justify-between gap-6">
            <div class="max-w-2xl">
                <span class="badge-clair">
                    <x-icone name="dashboard" class="size-4" />
                    Espace de gestion ENEAM
                </span>
                <h3 id="bienvenue-titre" class="mt-4 mb-2 text-[1.75rem] leading-tight font-bold">Bienvenue dans l'espace PV</h3>
                <p class="mb-0 text-sm leading-relaxed">Retrouvez vos procès-verbaux, suivez les dépôts et accédez rapidement aux outils de gestion.</p>
            </div>
            @can('create', App\Models\Pv::class)
                <x-bouton :href="route('pv.create')" class="bouton-sur-fond-bleu">
                    <x-icone name="ajout" class="size-4" />
                    Déposer un PV
                </x-bouton>
            @endcan
        </div>
    </section>

    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        <x-carte titre="Total des PV" sous-titre="Procès-verbaux enregistrés" icone="pv">
            <p class="mt-3 mb-0 text-[2.0625rem] leading-none font-bold text-primary-darker">{{ $stats['total_pv'] }}</p>
        </x-carte>

        <x-carte titre="Filières concernées" sous-titre="Filières avec au moins un PV" icone="referentiels" accent="info">
            <p class="mt-3 mb-0 text-[2.0625rem] leading-none font-bold text-info-darker">{{ $stats['pv_par_filiere']->count() }}</p>
        </x-carte>

        <x-carte titre="Derniers dépôts" sous-titre="PV les plus récemment ajoutés" icone="ajout" accent="succes">
            <p class="mt-3 mb-0 text-[2.0625rem] leading-none font-bold text-success-darker">{{ $stats['derniers_pv']->count() }}</p>
        </x-carte>
    </div>

    <div class="mt-3.5 grid gap-3 xl:grid-cols-2">
        <x-carte titre="PV par filière" sous-titre="Répartition des procès-verbaux">
            @if ($stats['pv_par_filiere']->isEmpty())
                <div class="mt-6">
                    <x-etat-vide titre="Aucun PV enregistré" message="Les répartitions apparaîtront après le premier dépôt." icone="pv" />
                </div>
            @else
                <ul class="mt-5 mb-0 flex list-none flex-col gap-4 ps-0">
                    @foreach ($stats['pv_par_filiere'] as $ligne)
                        @php
                            $pourcentage = $stats['total_pv'] > 0 ? (int) round($ligne->total * 100 / $stats['total_pv']) : 0;
                        @endphp
                        <li>
                            <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                                <span class="font-medium text-default">{{ $ligne->filiere?->code ?? '—' }} — {{ $ligne->filiere?->nom ?? 'Filière supprimée' }}</span>
                                <span class="shrink-0 text-muted">{{ $ligne->total }}</span>
                            </div>
                            <div class="progress" role="img" aria-label="{{ $pourcentage }} pour cent des PV">
                                <div class="progress-bar bg-primary" style="width: {{ $pourcentage }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-carte>

        <section class="card overflow-hidden" aria-labelledby="derniers-pv-titre">
            <div class="card-body px-4 pb-4">
                <h3 id="derniers-pv-titre" class="card-title mb-1.5 px-4">Derniers PV déposés</h3>
                <p class="card-subtitle mb-0 px-4">Les procès-verbaux les plus récents.</p>
            </div>

            @if ($stats['derniers_pv']->isEmpty())
                <x-etat-vide titre="Aucun PV récent" message="Déposez un procès-verbal pour le voir apparaître ici." icone="pv" />
            @else
                <x-tableau label="Derniers procès-verbaux déposés" min="min-w-[760px]">
                    <thead>
                        <tr>
                            <th scope="col">Année</th>
                            <th scope="col">Filière</th>
                            <th scope="col">Niveau</th>
                            <th scope="col">Classe</th>
                            <th scope="col">Déposé par</th>
                            <th scope="col">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stats['derniers_pv'] as $pv)
                            <tr>
                                <td>{{ $pv->anneeAcademique?->libelle ?? '—' }}</td>
                                <td class="font-medium text-default">
                                    @can('view', $pv)
                                        <a class="text-link" href="{{ route('pv.show', $pv) }}" aria-label="Voir le PV {{ $pv->filiere?->code ?? '—' }} {{ $pv->niveau?->code ?? '—' }}">{{ $pv->filiere?->code ?? '—' }}</a>
                                    @else
                                        {{ $pv->filiere?->code ?? '—' }}
                                    @endcan
                                </td>
                                <td>{{ $pv->niveau?->code ?? '—' }}</td>
                                <td>{{ $pv->groupe ?? 'X' }}</td>
                                <td>{{ $pv->auteur?->name ?? '—' }}</td>
                                <td>{{ $pv->date_deliberation?->format('d/m/Y') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-tableau>
            @endif
        </section>
    </div>
</x-app-layout>
