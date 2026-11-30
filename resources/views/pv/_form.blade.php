@php
    $pv = $pv ?? null;
    $methode = $methode ?? 'POST';
    $filiereSelectionnee = old('filiere_id', $pv->filiere_id ?? '');
    $sousFiliereSelectionnee = old('sous_filiere_id', $pv->sous_filiere_id ?? '');
    $niveauSelectionne = old('niveau_id', $pv->niveau_id ?? '');
    $groupeSelectionne = old('groupe', $pv->groupe ?? '');
    $dateSelectionnee = old('date_deliberation', $pv ? $pv->date_deliberation->format('Y-m-d') : '');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card p-6 sm:p-8" x-data="{ envoi: false }" @submit="envoi = true">
    @csrf
    @if (strtoupper($methode) !== 'POST')
        @method($methode)
    @endif

    <div class="grid gap-8 lg:grid-cols-2">
        <section aria-labelledby="identification-titre">
            <h3 id="identification-titre" class="card-title mb-5">Identification</h3>
            <div class="grid gap-6 sm:grid-cols-2">
                <x-champ
                    name="annee_academique_id"
                    label="Année académique"
                    type="select"
                    :options="$annees->pluck('libelle', 'id')->all()"
                    vide="Choisir une année"
                    required
                    :valeur="old('annee_academique_id', $pv->annee_academique_id ?? null)"
                />

                <div>
                    <label for="filiere_id" class="block text-sm font-medium text-default">Filière <span class="text-danger" aria-hidden="true"> *</span></label>
                    <select id="filiere_id" name="filiere_id" required class="form-control mt-1" @error('filiere_id') aria-invalid="true" aria-describedby="erreur-filiere" @enderror>
                        <option value="">Choisir une filière</option>
                        @foreach ($filieres as $filiere)
                            <option value="{{ $filiere->id }}" @selected($filiereSelectionnee == $filiere->id)>{{ $filiere->code }} — {{ $filiere->nom }} ({{ $filiere->cycle->libelle() }})</option>
                        @endforeach
                    </select>
                    @error('filiere_id')
                        <ul id="erreur-filiere" class="mt-2 space-y-1 text-sm text-danger" role="alert"><li>{{ $message }}</li></ul>
                    @enderror
                </div>

                <div>
                    <label for="sous_filiere_id" class="block text-sm font-medium text-default">Sous-filière</label>
                    <select id="sous_filiere_id" name="sous_filiere_id" class="form-control mt-1" @error('sous_filiere_id') aria-invalid="true" aria-describedby="erreur-sous-filiere" @enderror>
                        <option value="">Aucune sous-filière</option>
                        @if ($pv && $pv->sousFiliere)
                            <option value="{{ $pv->sousFiliere->id }}" @selected($sousFiliereSelectionnee == $pv->sousFiliere->id)>{{ $pv->sousFiliere->code }} — {{ $pv->sousFiliere->nom }}</option>
                        @endif
                    </select>
                    <p class="mt-1 text-xs text-muted">La sous-filière ne se choisit que si la spécialisation existe.</p>
                    @error('sous_filiere_id')
                        <ul id="erreur-sous-filiere" class="mt-2 space-y-1 text-sm text-danger" role="alert"><li>{{ $message }}</li></ul>
                    @enderror
                </div>

                <div>
                    <label for="niveau_id" class="block text-sm font-medium text-default">Niveau <span class="text-danger" aria-hidden="true"> *</span></label>
                    <select id="niveau_id" name="niveau_id" required class="form-control mt-1" @error('niveau_id') aria-invalid="true" aria-describedby="erreur-niveau" @enderror>
                        <option value="">Choisir un niveau</option>
                        @foreach ($niveaux as $niveau)
                            <option value="{{ $niveau->id }}" @selected($niveauSelectionne == $niveau->id)>{{ $niveau->code }} — {{ $niveau->libelle }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-muted">Seuls les niveaux du cycle de la filière sont proposés.</p>
                    @error('niveau_id')
                        <ul id="erreur-niveau" class="mt-2 space-y-1 text-sm text-danger" role="alert"><li>{{ $message }}</li></ul>
                    @enderror
                </div>

                <x-champ name="groupe" label="Classe" type="select" :options="array_combine($groupes, $groupes)" vide="Aucun groupe (X)" :valeur="$groupeSelectionne" />

                <x-champ name="date_deliberation" label="Date de délibération" type="date" required :valeur="$dateSelectionnee" max="{{ now()->toDateString() }}" />
            </div>
        </section>

        <section aria-labelledby="document-titre">
            <h3 id="document-titre" class="card-title mb-5">Document</h3>

            @if ($pv)
                <div class="mb-6 rounded-lg border border-default bg-subtle p-4 text-sm">
                    <p class="mb-1 font-semibold text-default">Fichier actuel</p>
                    <a class="text-link" href="{{ route('pv.apercu', $pv) }}">{{ $pv->fichier_nom_original }}</a>
                    <p class="mt-1 mb-0 text-muted">{{ $pv->fichier_taille_lisible }}</p>
                </div>
            @endif

            <x-zone-depot
                name="fichier"
                :label="$pv ? 'Remplacer le fichier (facultatif)' : 'Fichier du PV'"
                :required="! $pv"
                aide="PDF, JPG ou PNG, 20 Mo maximum."
            />

            <div class="mt-6">
                <x-champ name="observations" label="Observations" type="textarea" :valeur="old('observations', $pv->observations ?? null)" />
            </div>
        </section>
    </div>

    <x-actions label="Actions du formulaire" class="mt-8" bordure>
        <x-bouton :href="route('pv.index')" couleur="secondaire">
            <x-icone name="fermer" class="size-4" />
            Annuler
        </x-bouton>
        <x-bouton type="submit" couleur="enregistrer" x-bind:disabled="envoi">
            <x-icone name="enregistrer" class="size-4" />
            Enregistrer
        </x-bouton>
    </x-actions>
</form>

@push('scripts')
    <script>
        (() => {
            const selectFiliere = document.getElementById('filiere_id');
            if (! selectFiliere) {
                return;
            }

            const selectSousFiliere = document.getElementById('sous_filiere_id');
            const selectNiveau = document.getElementById('niveau_id');
            const urlSousFilieres = @json(route('ajax.sous-filieres', '__FILIERE__'));
            const urlNiveaux = @json(route('ajax.niveaux', '__FILIERE__'));
            const sousFiliereInitiale = @json((string) $sousFiliereSelectionnee);
            const niveauInitial = @json((string) $niveauSelectionne);

            const vider = (select, libelle) => {
                select.innerHTML = '';
                const option = document.createElement('option');
                option.value = '';
                option.textContent = libelle;
                select.appendChild(option);
            };

            const charger = async (id, conserver) => {
                if (! id) {
                    vider(selectSousFiliere, 'Aucune sous-filière');
                    vider(selectNiveau, 'Choisir un niveau');
                    return;
                }

                try {
                    const [reponseSousFilieres, reponseNiveaux] = await Promise.all([
                        fetch(urlSousFilieres.replace('__FILIERE__', id), { headers: { Accept: 'application/json' } }),
                        fetch(urlNiveaux.replace('__FILIERE__', id), { headers: { Accept: 'application/json' } }),
                    ]);

                    if (! reponseSousFilieres.ok || ! reponseNiveaux.ok) {
                        return;
                    }

                    const sousFilieres = await reponseSousFilieres.json();
                    const niveaux = await reponseNiveaux.json();

                    vider(selectSousFiliere, 'Aucune sous-filière');
                    sousFilieres.forEach((sousFiliere) => {
                        const option = document.createElement('option');
                        option.value = String(sousFiliere.id);
                        option.textContent = sousFiliere.code + ' — ' + sousFiliere.nom;
                        selectSousFiliere.appendChild(option);
                    });

                    vider(selectNiveau, 'Choisir un niveau');
                    niveaux.forEach((niveau) => {
                        const option = document.createElement('option');
                        option.value = String(niveau.id);
                        option.textContent = niveau.code + ' — ' + niveau.libelle;
                        selectNiveau.appendChild(option);
                    });

                    selectSousFiliere.value = conserver ? sousFiliereInitiale : '';
                    selectNiveau.value = conserver ? niveauInitial : '';
                } catch (erreur) {
                    console.error('Chargement des référentiels impossible.', erreur);
                }
            };

            selectFiliere.addEventListener('change', () => charger(selectFiliere.value, false));
            if (selectFiliere.value) {
                charger(selectFiliere.value, true);
            }
        })();
    </script>
@endpush
