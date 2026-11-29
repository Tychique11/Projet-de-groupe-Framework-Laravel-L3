@props(['taille' => 24, 'texte' => true])
<a href="{{ route('dashboard') }}" class="logo-rhombus flex items-center gap-1.5 rounded leading-none font-bold text-default no-underline focus:outline-none focus:ring-2 focus:ring-primary-light" aria-label="Accueil Gestion des PV">
    <img src="{{ asset('template/images/logo-eneam.jpg') }}" alt="Logo ENEAM" style="height: {{ (int) $taille }}px;" class="w-auto object-contain">
    @if ($texte)
        <span class="text-[1.3125rem]">PV ENEAM</span>
    @endif
</a>
