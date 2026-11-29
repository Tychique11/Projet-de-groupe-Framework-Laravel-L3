@props(['label' => 'Tableau', 'min' => 'min-w-[900px]', 'striped' => false])
<div class="overflow-x-auto">
    <table {{ $attributes->merge(['class' => 'table mb-0' . ($striped ? ' table-striped-odd' : '') . ' ' . $min, 'aria-label' => $label]) }}>
        {{ $slot }}
    </table>
</div>
