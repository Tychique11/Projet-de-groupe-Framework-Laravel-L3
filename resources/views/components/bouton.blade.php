@props(['type' => 'button', 'href' => null, 'couleur' => 'primaire', 'compact' => false])
@php
    $couleurs = [
        'primaire' => 'btn btn-primary',
        'secondaire' => 'btn btn-outline-neutral',
        'danger' => 'btn btn-danger',
        'info' => 'btn btn-info',
        'succes' => 'btn btn-success',
        'attention' => 'btn btn-warning',
        'voir' => 'btn btn-info',
        'detail' => 'btn btn-info',
        'apercu' => 'btn btn-info',
        'telecharger' => 'btn btn-info',
        'modifier' => 'btn btn-primary',
        'enregistrer' => 'btn btn-primary',
        'restaurer' => 'btn btn-success',
        'activer' => 'btn btn-success',
        'desactiver' => 'btn btn-danger',
        'supprimer' => 'btn btn-danger',
    ];
    $classes = ($couleurs[$couleur] ?? $couleurs['primaire']) . ($compact ? ' btn-compact' : '');
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
