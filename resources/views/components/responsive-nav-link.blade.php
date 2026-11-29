@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-md px-3 py-2 text-start text-base font-medium text-primary bg-primary-lighter focus:outline-none focus:text-primary-darker focus:bg-primary-lighter transition duration-150 ease-in-out'
            : 'block w-full rounded-md px-3 py-2 text-start text-base font-medium text-muted hover:text-default hover:bg-subtle focus:outline-none focus:text-default focus:bg-subtle transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
