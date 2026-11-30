@props(['name', 'class' => 'h-5 w-5'])
@php
    $chemins = [
        'dashboard' => '<path d="M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z"/>',
        'pv' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Zm2 14H8v-2h8v2Zm0-4H8v-2h8v2Zm-3-4V3.5L18.5 8H13Z"/>',
        'ajout' => '<path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2Z"/>',
        'utilisateurs' => '<path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4.42 0-8 1.79-8 4v2h16v-2c0-2.21-3.58-4-8-4Z"/>',
        'referentiels' => '<path d="M12 7V3H2v18h20V7H12Zm-2 12H4v-2h6v2Zm0-4H4v-2h6v2Zm0-4H4V9h6v2Zm10 8h-6v-2h6v2Zm0-4h-6v-2h6v2Zm0-4h-6V9h6v2ZM12 5v2H4V5h8Z"/>',
        'audit' => '<path d="M19 3h-4.18A3 3 0 0 0 12 1.5 3 3 0 0 0 9.18 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Zm-7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm7 16H5V5h2v2h10V5h2v14ZM7 9h10v2H7V9Zm0 4h7v2H7v-2Z"/>',
        'corbeille' => '<path d="M6 19a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7H6v12ZM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4Z"/>',
        'profil' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 13.9a8 8 0 0 1-5.4-2.1c.6-2.4 2.7-3.8 5.4-3.8s4.8 1.4 5.4 3.8A8 8 0 0 1 12 20.9Z"/>',
        'deconnexion' => '<path d="M10 17v-3H3v-4h7V7l5 5-5 5Zm9-12h-6v2h6v10h-6v2h6a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2Z"/>',
        'menu' => '<path d="M3 6h18v2H3V6Zm0 5h18v2H3v-2Zm0 5h18v2H3v-2Z"/>',
        'fermer' => '<path d="m18.3 5.7-1.4-1.4L12 9.2 7.1 4.3 5.7 5.7 10.6 10.6 5.7 15.5l1.4 1.4L12 12l4.9 4.9 1.4-1.4-4.9-4.9 4.9-4.9Z"/>',
        'chevron' => '<path d="m9.3 6.3 5.7 5.7-5.7 5.7L8 16l4-4-4-4 1.3-1.7Z"/>',
        'chevron-gauche' => '<path d="m14.7 6.3-5.7 5.7 5.7 5.7L16 16l-4-4 4-4-1.3-1.7Z"/>',
        'info' => '<path d="M11 7h2v2h-2V7Zm0 4h2v6h-2v-6Zm1-9a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/>',
        'recherche' => '<path d="M15.5 14h-.8l-.3-.3a6.5 6.5 0 1 0-.7.7l.3.3v.8l5 5 1.5-1.5-5-5Zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9Z"/>',
        'fichier' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Zm0 2.5L18.5 9H14V4.5ZM8 13h8v2H8v-2Zm0 4h6v2H8v-2Z"/>',
        'telecharger' => '<path d="M12 16l4-4-1.4-1.4L13 12.2V4h-2v8.2L9.4 10.6 8 12l4 4Zm-7 2h14v2H5v-2Z"/>',
        'restaurer' => '<path d="M12 5V1L7 6l5 5V7a5 5 0 1 1-5 5H5a7 7 0 1 0 7-7Z"/>',
        'oeil' => '<path d="M12 5c-5 0-9.3 3.1-11 7 1.7 3.9 6 7 11 7s9.3-3.1 11-7c-1.7-3.9-6-7-11-7Zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10Zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>',
        'oeil-barre' => '<path d="M2.1 3.5 3.5 2.1l18.4 18.4-1.4 1.4-3.2-3.2A12.8 12.8 0 0 1 12 19c-5 0-9.3-3.1-11-7a12.9 12.9 0 0 1 3.6-4.6L2.1 3.5Zm9.9 2.5c.3 0 .7 0 1 .1l1.9 1.9A3 3 0 0 0 9 12l1.9 1.9A5 5 0 0 1 12 6Zm8.9 3.5a12.7 12.7 0 0 1 1 2c-1.7 3.9-6 7-11 7-1.1 0-2.2-.2-3.2-.5l-1.5-1.5c1.4.6 3 .9 4.7.9 4.3 0 8-2.5 10-6.9Z"/>',
        'modifier' => '<path d="m3 17.2 11.1-11.1 3.8 3.8L6.8 21H3v-3.8Zm13.5-13.5 1.8-1.8a1.6 1.6 0 0 1 2.2 0l1.8 1.8a1.6 1.6 0 0 1 0 2.2l-1.8 1.8-3.8-3.8a1.6 1.6 0 0 1-2.2 0Z"/>',
        'enregistrer' => '<path d="M9 16.2 4.8 12 3.4 13.4 9 19 21 7l-1.4-1.4L9 16.2Z"/>',
    ];
@endphp
<svg {{ $attributes->except('class')->merge(['class' => $class]) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    {!! $chemins[$name] ?? '' !!}
</svg>
