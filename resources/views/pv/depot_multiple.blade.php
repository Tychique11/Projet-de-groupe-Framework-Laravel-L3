<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Dépôt multiple de procès-verbaux</h2>
                <p class="mt-2 mb-0 text-muted">Préparez plusieurs PV en une seule page, puis déposez-les les uns après les autres.</p>
            </div>
            <x-actions label="Actions du dépôt multiple">
                <x-bouton :href="route('pv.create')" couleur="secondaire">
                    <x-icone name="ajout" class="size-4" />
                    Dépôt simple
                </x-bouton>
            </x-actions>
        </div>
    </x-slot>

    <div
        id="depot-multiple"
        data-url-store="{{ route('pv.store') }}"
        data-csrf="{{ csrf_token() }}"
        data-groupes="{{ implode(',', $groupes) }}"
        class="space-y-4"
    >
        <script type="application/json" id="donnees-depot">@json($referentiels)</script>

        <section class="card p-6 sm:p-8" aria-labelledby="etape-annee-titre">
            <div class="mb-5 flex items-start gap-3">
                <span class="badge badge-primary size-8 shrink-0 justify-center p-0 text-sm font-bold">1</span>
                <div>
                    <h3 id="etape-annee-titre" class="card-title mb-1">Choisir l'année académique</h3>
                    <p class="card-subtitle mb-0">Cette année est appliquée à tous les fichiers du dépôt.</p>
                </div>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <x-champ
                    name="annee_academique_id"
                    label="Année académique"
                    type="select"
                    :options="$annees->pluck('libelle', 'id')->all()"
                    vide="Choisir une année"
                    required
                />
                <div class="flex items-end">
                    <p class="mb-0 text-sm text-muted">Formats acceptés : PDF, JPG et PNG, 20 Mo maximum par fichier.</p>
                </div>
            </div>
        </section>

        <section class="card p-6 sm:p-8" aria-labelledby="etape-fichiers-titre">
            <div class="mb-5 flex items-start gap-3">
                <span class="badge badge-primary size-8 shrink-0 justify-center p-0 text-sm font-bold">2</span>
                <div>
                    <h3 id="etape-fichiers-titre" class="card-title mb-1">Sélectionner les fichiers</h3>
                    <p class="card-subtitle mb-0">Glissez-déposez vos fichiers ou utilisez le bouton « Parcourir ».</p>
                </div>
            </div>
            <div
                id="zone-depot"
                class="zone-depot flex cursor-pointer flex-col items-center justify-center px-6 py-12 text-center"
                role="button"
                tabindex="0"
                aria-label="Glisser-déposer ou parcourir plusieurs fichiers"
            >
                <x-icone name="fichier" class="h-10 w-10 text-muted" />
                <p class="mt-3 mb-1 text-base font-semibold text-default">Glissez-déposez vos fichiers ici</p>
                <p class="mb-0 text-sm text-muted">ou cliquez sur « Parcourir »</p>
                <input id="fichiers-pv" type="file" multiple accept=".pdf,.jpg,.jpeg,.png" class="sr-only" aria-label="Parcourir les fichiers">
            </div>
            <div class="mt-4 flex flex-wrap items-center gap-3">
                <x-bouton id="bouton-parcourir" type="button" couleur="secondaire">
                    <x-icone name="fichier" class="size-4" />
                    Parcourir
                </x-bouton>
                <p id="selection-fichiers" class="mb-0 text-sm text-muted" role="status" aria-live="polite">Aucun fichier sélectionné.</p>
            </div>
        </section>

        <section class="card overflow-hidden" aria-labelledby="etape-verification-titre">
            <div class="card-body px-4 pb-4 sm:px-6">
                <div class="flex items-start gap-3">
                    <span class="badge badge-primary size-8 shrink-0 justify-center p-0 text-sm font-bold">3</span>
                    <div>
                        <h3 id="etape-verification-titre" class="card-title mb-1">Vérifier avant dépôt</h3>
                        <p class="card-subtitle mb-0">Corrigez les lignes en rouge ; les lignes réussies sont verrouillées.</p>
                    </div>
                </div>
            </div>

            <x-tableau label="Fichiers à déposer" min="min-w-[1240px]">
                <thead>
                    <tr>
                        <th scope="col">Fichier</th>
                        <th scope="col">Taille</th>
                        <th scope="col">Filière</th>
                        <th scope="col">Sous-filière</th>
                        <th scope="col">Niveau</th>
                        <th scope="col">Classe</th>
                        <th scope="col">Date de délibération</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Détail des erreurs</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="lignes-depot"></tbody>
            </x-tableau>

            <div class="card-footer px-4 py-5 sm:px-6">
                <div class="mb-5">
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-3 text-sm">
                        <span class="font-medium text-default">Progression du dépôt</span>
                        <span id="progression-texte" class="text-muted" role="status" aria-live="polite">0 fichier traité sur 0.</span>
                    </div>
                    <div id="progression-depot" class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="Progression du dépôt multiple">
                        <div id="progression-barre" class="progress-bar bg-primary" style="width: 0%"></div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p id="resume-depot" class="mb-0 text-sm text-muted" role="status" aria-live="polite">Aucun fichier sélectionné.</p>
                    <x-actions label="Actions de validation du dépôt">
                        <x-bouton :href="route('pv.index')" couleur="secondaire">
                            <x-icone name="fermer" class="size-4" />
                            Annuler
                        </x-bouton>
                        <x-bouton id="bouton-depot" type="button" couleur="enregistrer" :disabled="true">
                            <x-icone name="enregistrer" class="size-4" />
                            Déposer
                        </x-bouton>
                    </x-actions>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
