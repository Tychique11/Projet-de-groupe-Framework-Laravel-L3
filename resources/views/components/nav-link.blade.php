@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold leading-5 text-default bg-primary-lighter focus:outline-none focus:ring-2 focus:ring-primary transition duration-150 ease-in-out'
            : 'inline-flex items-center rounded-md px-3 py-2 text-sm font-medium leading-5 text-muted hover:text-default hover:bg-neutral/5 focus:outline-none focus:text-default focus:ring-2 focus:ring-primary transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
