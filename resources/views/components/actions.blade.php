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
    {{ $attributes->merge(['class' => "actions-zone flex flex-wrap items-center {$alignement} {$espacement}" . ($compact ? ' actions-compact' : '') . ($bordure ? ' actions-avec-bordure border-t border-default' : '')]) }}
    role="group"
    aria-label="{{ $label }}"
>
    {{ $slot }}
</div>
