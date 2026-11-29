@props(['taille' => 24, 'texte' => true])
<a href="{{ route('dashboard') }}" class="logo-rhombus flex items-center gap-1.5 rounded leading-none font-bold text-default no-underline focus:outline-none focus:ring-2 focus:ring-primary-light" aria-label="Accueil Gestion des PV">
    <svg width="{{ $taille }}" height="{{ $taille }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect x="11.5" y="0.893372" width="15" height="15" transform="rotate(45 11.5 0.893372)" fill="#ffffff" stroke="#202020" stroke-linejoin="round" />
        <rect x="11.5" y="10.0147" width="8" height="8" transform="rotate(45 11.5 10.0147)" fill="#202020" stroke="#202020" stroke-linejoin="round" />
        <rect x="11.5" y="7.25739" width="6" height="6" transform="rotate(45 11.5 7.25739)" fill="#a0a0a0" stroke="#202020" stroke-linejoin="round" />
    </svg>
    @if ($texte)
        <span class="text-[1.3125rem]">PV ENEAM</span>
    @endif
</a>
