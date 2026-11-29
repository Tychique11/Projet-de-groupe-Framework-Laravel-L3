@props(['paginator'])
@if ($paginator->hasPages())
    <nav class="mt-6 flex items-center justify-center" aria-label="Navigation des pages">
        {{ $paginator->appends(request()->query())->links('pagination::tailwind') }}
    </nav>
@endif
