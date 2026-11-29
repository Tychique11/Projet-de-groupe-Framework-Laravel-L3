@props(['statut' => 'neutre'])
@php
    $classes = [
        'actif' => 'badge badge-success',
        'inactif' => 'badge badge-secondary',
        'supprime' => 'badge badge-danger',
        'reconnu' => 'badge badge-success',
        'a_corriger' => 'badge badge-danger',
        'succes' => 'badge badge-success',
        'erreur' => 'badge badge-danger',
        'en_cours' => 'badge badge-primary',
        'cycle' => 'badge badge-primary',
        'annee' => 'badge badge-secondary',
        'neutre' => 'badge badge-primary',
    ];
    $libelles = [
        'actif' => 'Actif',
        'inactif' => 'Inactif',
        'supprime' => 'Supprimé',
        'reconnu' => 'Reconnu',
        'a_corriger' => 'À corriger',
        'succes' => 'Réussi',
        'erreur' => 'Erreur',
        'en_cours' => 'En cours',
        'neutre' => 'En attente',
    ];
    $classe = $classes[$statut] ?? $classes['neutre'];
    $libelle = $libelles[$statut] ?? $statut;
@endphp
<span {{ $attributes->merge(['class' => $classe]) }}>
    @if ($slot->isEmpty())
        {{ $libelle }}
    @else
        {{ $slot }}
    @endif
</span>
