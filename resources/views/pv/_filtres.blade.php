@php
    $criteres = $criteres ?? [];
    $optionsFilieres = [];
    foreach ($filieres as $filiere) {
        $optionsFilieres[$filiere->id] = $filiere->code . ' — ' . $filiere->nom;
    }
    $videFiliere = 'Choisir une filière';
@endphp
@can('gerer-utilisateurs')
    @php($videFiliere = 'Toutes les filières')
@endcan

<form method="GET" action="{{ route('pv.index') }}" class="card mb-6" aria-labelledby="filtres-titre">
    <div class="card-body p-6 sm:p-8">
        <h2 id="filtres-titre" class="card-title mb-1.5">Rechercher un procès-verbal</h2>
        <p class="card-subtitle mb-0">Affinez les résultats avec les critères disponibles.</p>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-5">
            <x-select
                name="annee_academique_id"
                label="Année académique"
                :options="$annees->pluck('libelle', 'id')->all()"
                vide="Toutes les années"
                :valeur="$criteres['annee_academique_id'] ?? ''"
            />

            <x-select
                name="filiere_id"
                label="Filière"
                :options="$optionsFilieres"
                :vide="$videFiliere"
                :valeur="$criteres['filiere_id'] ?? ''"
            />

            <x-select
                name="sous_filiere_id"
                label="Sous-filière"
                :options="[]"
                vide="Toutes les sous-filières"
                :valeur="$criteres['sous_filiere_id'] ?? ''"
            />

            <x-select
                name="niveau_id"
                label="Niveau"
                :options="$niveaux->pluck('code', 'id')->all()"
                vide="Tous les niveaux"
                :valeur="$criteres['niveau_id'] ?? ''"
            />

            <x-select
                name="groupe"
                label="Classe"
                :options="array_combine($groupes, $groupes)"
                vide="Toutes les classes"
                :valeur="$criteres['groupe'] ?? ''"
            />
        </div>

        <x-actions label="Actions des filtres" class="mt-6" bordure>
            <x-bouton :href="route('pv.index')" couleur="secondaire">
                <x-icone name="fermer" class="size-4" />
                Réinitialiser
            </x-bouton>
            <x-bouton type="submit">
                <x-icone name="recherche" class="size-4" />
                Rechercher
            </x-bouton>
        </x-actions>
    </div>
</form>

@push('scripts')
    <script>
        (() => {
            const selectFiliere = document.getElementById('filiere_id');
            const selectSousFiliere = document.getElementById('sous_filiere_id');
            if (! selectFiliere || ! selectSousFiliere) {
                return;
            }

            const url = @json(route('ajax.sous-filieres', '__FILIERE__'));
            const initiale = @json((string) ($criteres['sous_filiere_id'] ?? ''));

            const charger = async (initial = false) => {
                if (! selectFiliere.value) {
                    selectSousFiliere.innerHTML = '<option value="">Toutes les sous-filières</option>';
                    return;
                }

                try {
                    const reponse = await fetch(url.replace('__FILIERE__', selectFiliere.value), { headers: { Accept: 'application/json' } });
                    if (! reponse.ok) {
                        return;
                    }

                    const sousFilieres = await reponse.json();
                    selectSousFiliere.innerHTML = '<option value="">Toutes les sous-filières</option>';
                    sousFilieres.forEach((sousFiliere) => {
                        const option = document.createElement('option');
                        option.value = String(sousFiliere.id);
                        option.textContent = sousFiliere.code + ' — ' + sousFiliere.nom;
                        selectSousFiliere.appendChild(option);
                    });

                    if (initial && initiale) {
                        selectSousFiliere.value = initiale;
                    }
                } catch (erreur) {
                    console.error('Chargement des sous-filières impossible.', erreur);
                }
            };

            selectFiliere.addEventListener('change', () => charger(false));
            charger(true);
        })();
    </script>
@endpush
