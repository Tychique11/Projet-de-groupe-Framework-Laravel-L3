@props(['titre' => null, 'sousTitre' => null, 'icone' => null, 'accent' => 'primaire'])
@php
    $accents = [
        'primaire' => 'stat-card',
        'info' => 'stat-card stat-card-info',
        'succes' => 'stat-card stat-card-success',
    ];
@endphp
<section {{ $attributes->merge(['class' => 'card' . ($icone ? ' ' . ($accents[$accent] ?? $accents['primaire']) : '')]) }}>
    <div class="card-body p-6 sm:p-8">
        @if ($icone)
            <span class="stat-icone mb-4">
                <x-icone :name="$icone" class="size-6" />
            </span>
        @endif
        @if ($titre)
            <h3 class="card-title mb-1.5">{{ $titre }}</h3>
        @endif
        @if ($sousTitre)
            <p class="card-subtitle mb-0">{{ $sousTitre }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
