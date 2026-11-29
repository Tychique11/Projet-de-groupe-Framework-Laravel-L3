@props(['label' => 'Actions', 'align' => 'end', 'compact' => false, 'bordure' => false])
@php
    $alignements = [
        'start' => 'justify-start',
        'center' => 'justify-center',
        'between' => 'justify-between',
    ];
    $alignement = $alignements[$align] ?? 'justify-end';
    $espacement = $compact ? 'gap-x-3 gap-y-2' : 'gap-3';
@endphp
<div
    {{ $attributes->merge(['class' => "flex flex-wrap items-center {$alignement} {$espacement}" . ($bordure ? ' border-t border-default pt-6' : '')]) }}
    role="group"
    aria-label="{{ $label }}"
>
    {{ $slot }}
</div>
