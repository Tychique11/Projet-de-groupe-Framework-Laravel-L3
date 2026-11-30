@php
    $annee = $annee ?? null;
    $methode = $methode ?? 'POST';
@endphp

<form method="POST" action="{{ $action }}" class="card p-6 sm:p-8" x-data='{
    debut: @json((string) old('annee_debut', $annee->annee_debut ?? '')),
    fin: @json((string) old('annee_fin', $annee->annee_fin ?? '')),
    obtenirLibelle() {
        if (/^\d{4}$/.test(String(this.debut)) && /^\d{4}$/.test(String(this.fin))) {
            return String(this.debut) + "-" + String(this.fin);
        }
        return null;
    }
}'>
    @csrf
    @if (strtoupper($methode) !== 'POST')
        @method($methode)
    @endif

    <div class="grid gap-6 sm:grid-cols-3">
        <x-champ name="annee_debut" label="Année de début" type="number" required :valeur="old('annee_debut', $annee->annee_debut ?? null)" x-model="debut" min="1900" max="2100" />
        <x-champ name="annee_fin" label="Année de fin" type="number" required :valeur="old('annee_fin', $annee->annee_fin ?? null)" x-model="fin" min="1900" max="2100" />
        <x-champ
            name="libelle"
            label="Libellé"
            type="text"
            required
            :valeur="old('libelle', $annee->libelle ?? null)"
            aide="Format AAAA-AAAA, calculé automatiquement."
            x-bind:value="obtenirLibelle() || $el.defaultValue"
        />
    </div>

    <x-actions label="Actions du formulaire" class="mt-8" bordure>
        <x-bouton :href="route('admin.annees.index')" couleur="secondaire">
            <x-icone name="fermer" class="size-4" />
            Annuler
        </x-bouton>
        <x-bouton type="submit" couleur="enregistrer">
            <x-icone name="enregistrer" class="size-4" />
            {{ $libelle }}
        </x-bouton>
    </x-actions>
</form>
