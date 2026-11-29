@props(['titre' => null, 'sousTitre' => null])
<section {{ $attributes->merge(['class' => 'card']) }}>
    <div class="card-body p-6 sm:p-8">
        @if ($titre)
            <h3 class="card-title mb-1.5">{{ $titre }}</h3>
        @endif
        @if ($sousTitre)
            <p class="card-subtitle mb-0">{{ $sousTitre }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
