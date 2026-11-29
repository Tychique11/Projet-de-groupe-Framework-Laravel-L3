@props(['type' => 'button', 'href' => null, 'couleur' => 'primaire'])
@php
    $couleurs = [
        'primaire' => 'btn btn-primary',
        'secondaire' => 'btn btn-outline-neutral',
        'danger' => 'btn btn-danger',
    ];
    $classes = $couleurs[$couleur] ?? $couleurs['primaire'];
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
