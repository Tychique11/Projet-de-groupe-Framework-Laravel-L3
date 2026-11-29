@props(['route' => null, 'referentiels' => null, 'ouvert' => false])
@php
    $cle = $route ?? request()->route()?->getName();
    $estDepot = $cle === 'pv.depot-multiple';
    $estFormulaireDepot = in_array($cle, ['pv.create', 'pv.edit'], true);
    $ligne = __('aide.' . $cle);
    $texte = is_string($ligne) && $ligne !== 'aide.' . $cle ? $ligne : __('aide.defaut');
@endphp
@if ($estDepot)
    <section class="aide aide--depot mb-6 rounded-lg border border-warning bg-warning-lighter p-4" aria-labelledby="aide-depot-titre">
        <div class="flex items-start gap-3">
            <x-icone name="info" class="aide-icone mt-0.5 h-5 w-5 shrink-0 text-warning-darker" />
            <div class="min-w-0 flex-1">
                <h2 id="aide-depot-titre" class="aide-titre text-base font-semibold text-warning-darker">{{ __('aide.titre') }}</h2>
                <p class="aide-texte mt-1 text-sm leading-relaxed text-warning-darker">{{ $texte }}</p>
                <p class="mt-3 text-sm font-semibold text-warning-darker">
                    Format exact : <code class="rounded bg-default px-2 py-1 font-mono text-xs">{{ __('aide.depot.format') }}</code>
                </p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-warning-darker">
                    @foreach (__('aide.depot.exemples') as $exemple)
                        <li><code class="rounded bg-default px-2 py-1 font-mono text-xs">{{ $exemple }}</code></li>
                    @endforeach
                </ul>
                @if ($referentiels)
                    <details class="mt-3 rounded border border-warning bg-default p-3">
                        <summary class="cursor-pointer text-sm font-semibold text-warning-darker focus:outline-none focus:ring-2 focus:ring-primary">{{ __('aide.depot.codes') }}</summary>
                        <div class="mt-3 grid gap-4 sm:grid-cols-3">
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wide text-default">{{ __('aide.depot.filieres') }}</h3>
                                <ul class="mt-1 space-y-1 text-sm text-muted">
                                    @foreach ($referentiels['filieres'] ?? [] as $filiere)
                                        <li><code class="font-mono text-default">{{ $filiere['code'] }}</code> ({{ $filiere['cycle'] }}) — {{ $filiere['nom'] }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wide text-default">{{ __('aide.depot.sous_filieres') }}</h3>
                                <ul class="mt-1 space-y-1 text-sm text-muted">
                                    @foreach ($referentiels['filieres'] ?? [] as $filiere)
                                        @foreach ($filiere['sous_filieres'] ?? [] as $sousFiliere)
                                            <li><code class="font-mono text-default">{{ $sousFiliere['code'] }}</code> — {{ $filiere['code'] }}</li>
                                        @endforeach
                                    @endforeach
                                </ul>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wide text-default">{{ __('aide.depot.niveaux') }}</h3>
                                <ul class="mt-1 space-y-1 text-sm text-muted">
                                    @php
                                        $cyclesAutorises = collect($referentiels['filieres'] ?? [])->pluck('cycle')->filter()->unique()->all();
                                        $niveauxAutorises = collect($referentiels['niveaux'] ?? [])->filter(fn ($niveau) => in_array($niveau['cycle'], $cyclesAutorises, true));
                                    @endphp
                                    @foreach ($niveauxAutorises as $niveau)
                                        <li><code class="font-mono text-default">{{ $niveau['code'] }}</code> ({{ $niveau['cycle'] }})</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </details>
                @endif
            </div>
        </div>
    </section>
@elseif ($estFormulaireDepot)
    <section class="aide mb-6 rounded-lg border border-primary-light bg-primary-lighter p-4" aria-labelledby="aide-titre">
        <h2 id="aide-titre" class="aide-titre flex items-center gap-2 text-sm font-semibold text-primary-darker">
            <x-icone name="info" class="aide-icone h-5 w-5 shrink-0 text-primary" />
            {{ __('aide.titre') }}
        </h2>
        <p class="aide-texte mt-2 mb-0 text-sm leading-relaxed text-primary-darker">{{ $texte }}</p>
    </section>
@else
    <section x-data='{ ouvert: @json((bool) $ouvert) }' class="aide mb-6 rounded-lg border border-primary-light bg-primary-lighter p-4" aria-labelledby="aide-titre">
        <button type="button" @click="ouvert = ! ouvert" :aria-expanded="ouvert" aria-controls="aide-contenu" class="flex w-full items-center justify-between gap-3 rounded text-left text-sm font-semibold text-primary-darker focus:outline-none focus:ring-2 focus:ring-primary">
            <span class="flex items-center gap-2">
                <x-icone name="info" class="aide-icone h-5 w-5 shrink-0 text-primary" />
                <span id="aide-titre" class="aide-titre">{{ __('aide.titre') }}</span>
            </span>
            <span x-text="ouvert ? 'Masquer' : 'Afficher'" class="shrink-0 text-xs font-medium text-primary"></span>
        </button>
        <div id="aide-contenu" x-show="ouvert" x-cloak class="aide-texte mt-3 text-sm leading-relaxed text-primary-darker">
            {{ $texte }}
        </div>
    </section>
@endif
