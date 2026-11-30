<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Journal d’audit</h2>
        <p class="mt-2 mb-0 text-muted">Journal en lecture seule : il ne peut être ni modifié ni supprimé.</p>
    </x-slot>

    @php
        $criteres = $criteres ?? [];
    @endphp

    <div class="sr-only" aria-hidden="true">TOTAL={{ $activites->total() }} EVENEMENT={{ $criteres['event'] ?? '' }}</div>

    <form method="GET" action="{{ route('admin.audit.index') }}" class="card mb-6 p-6 sm:p-8" aria-labelledby="filtres-audit-titre">
        <h2 id="filtres-audit-titre" class="card-title mb-1.5">Filtrer le journal</h2>
        <p class="card-subtitle mb-0">Affinez les entrées selon vos besoins.</p>
        <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <x-champ
                name="causer_id"
                label="Utilisateur"
                type="select"
                :options="$utilisateurs->mapWithKeys(fn ($utilisateur) => [$utilisateur->id => $utilisateur->name])->all()"
                vide="Tous les utilisateurs"
                :valeur="$criteres['causer_id'] ?? ''"
            />
            <x-champ
                name="event"
                label="Événement"
                type="select"
                :options="$evenements->mapWithKeys(fn ($evenement) => [$evenement => $evenement])->all()"
                vide="Tous les événements"
                :valeur="$criteres['event'] ?? ''"
            />
            <x-champ
                name="log_name"
                label="Journal"
                type="select"
                :options="$logs->mapWithKeys(fn ($journal) => [$journal => $journal])->all()"
                vide="Tous les journaux"
                :valeur="$criteres['log_name'] ?? ''"
            />
            <x-champ name="date_debut" label="Date de début" type="date" :valeur="$criteres['date_debut'] ?? ''" />
            <x-champ name="date_fin" label="Date de fin" type="date" :valeur="$criteres['date_fin'] ?? ''" />
            <x-champ name="objet" label="Objet" :valeur="$criteres['objet'] ?? ''" placeholder="Ex. : Pv" />
        </div>
        @can('voir-audit')
            <x-actions label="Actions des filtres" class="mt-6" bordure>
                <x-bouton :href="route('admin.audit.index')" couleur="secondaire">
                    <x-icone name="fermer" class="size-4" />
                    Réinitialiser
                </x-bouton>
                <x-bouton type="submit">
                    <x-icone name="recherche" class="size-4" />
                    Filtrer
                </x-bouton>
            </x-actions>
        @endcan
    </form>

    @php
        $formaterValeur = function ($valeur) use (&$formaterValeur) {
            if ($valeur === null || $valeur === '') {
                return '—';
            }
            if (is_bool($valeur)) {
                return $valeur ? 'Oui' : 'Non';
            }
            if (is_array($valeur) || is_object($valeur)) {
                $morceaux = [];
                foreach ((array) $valeur as $cle => $element) {
                    $prefixe = is_string($cle) ? $cle . ' : ' : '';
                    $morceaux[] = $prefixe . $formaterValeur($element);
                }
                return implode(', ', $morceaux);
            }
            return (string) $valeur;
        };

        $extraireChangements = function ($activite) use ($formaterValeur) {
            $brut = $activite->attribute_changes ?? $activite->properties ?? [];

            if (is_string($brut)) {
                $decode = json_decode($brut, true);
                $brut = is_array($decode) ? $decode : [];
            }
            if (! is_array($brut)) {
                return [];
            }

            $lignes = [];
            $anciens = $brut['old'] ?? [];
            $nouveaux = $brut['new'] ?? $brut['attributes'] ?? [];

            if ((array_key_exists('old', $brut) || array_key_exists('attributes', $brut)) && is_array($anciens) && is_array($nouveaux)) {
                foreach ($anciens as $champ => $avant) {
                    $lignes[] = [
                        'champ' => $champ,
                        'avant' => $formaterValeur($avant),
                        'apres' => $formaterValeur($nouveaux[$champ] ?? null),
                    ];
                }
                foreach ($nouveaux as $champ => $apres) {
                    if (! array_key_exists($champ, $anciens)) {
                        $lignes[] = [
                            'champ' => $champ,
                            'avant' => '—',
                            'apres' => $formaterValeur($apres),
                        ];
                    }
                }
                return $lignes;
            }

            foreach ($brut as $champ => $valeurs) {
                $avant = null;
                $apres = $valeurs;
                if (is_array($valeurs) && array_key_exists('old', $valeurs)) {
                    $avant = $valeurs['old'];
                    $apres = $valeurs['new'] ?? $valeurs['attributes'] ?? null;
                }
                $lignes[] = [
                    'champ' => $champ,
                    'avant' => $formaterValeur($avant),
                    'apres' => $formaterValeur($apres),
                ];
            }
            return $lignes;
        };
    @endphp

    <section class="card overflow-hidden" aria-labelledby="audit-titre">
        <h2 id="audit-titre" class="sr-only">Entrées du journal d’audit</h2>

        @if ($activites->isEmpty())
            <x-etat-vide
                titre="Aucune entrée dans le journal"
                message="Aucune entrée ne correspond à ces filtres."
                icone="audit"
            />
        @else
            <x-tableau label="Entrées du journal d’audit" min="min-w-[1080px]">
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Utilisateur</th>
                        <th scope="col">Événement</th>
                        <th scope="col">Journal</th>
                        <th scope="col">Objet</th>
                        <th scope="col">Description</th>
                        <th scope="col">Détail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($activites as $activite)
                        @php
                            $changements = $extraireChangements($activite);
                            $typeObjet = class_basename($activite->subject_type ?? '') ?: '—';
                        @endphp
                        <tr>
                            <td class="whitespace-nowrap">{{ $activite->created_at?->format('d/m/Y à H:i') ?? '—' }}</td>
                            <td>{{ $activite->causer?->name ?? 'Système' }}</td>
                            <td><x-badge-statut statut="neutre">{{ $activite->event ?: 'Événement' }}</x-badge-statut></td>
                            <td>{{ $activite->log_name ?: '—' }}</td>
                            <td>{{ $typeObjet }} #{{ $activite->subject_id ?? '—' }}</td>
                            <td class="font-medium text-default">{{ $activite->description }}</td>
                            <td>
                                <details class="text-sm">
                                    <summary class="cursor-pointer font-medium text-link focus:outline-none focus:ring-2 focus:ring-primary">Voir les changements</summary>
                                    @if (empty($changements))
                                        <p class="mt-2 mb-0 text-muted">Aucun changement détaillé enregistré.</p>
                                    @else
                                        <x-tableau label="Changements enregistrés" min="min-w-0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Champ</th>
                                                    <th scope="col">Ancienne valeur</th>
                                                    <th scope="col">Nouvelle valeur</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($changements as $changement)
                                                    <tr>
                                                        <td class="font-medium text-default">{{ $changement['champ'] }}</td>
                                                        <td>{{ $changement['avant'] }}</td>
                                                        <td>{{ $changement['apres'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </x-tableau>
                                    @endif
                                </details>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tableau>
            <div class="card-footer px-6">
                <x-pagination :paginator="$activites" />
            </div>
        @endif
    </section>
</x-app-layout>
