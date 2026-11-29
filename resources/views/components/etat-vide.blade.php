@props(['titre', 'message', 'icone' => 'pv'])
<div class="p-10 text-center">
    <x-icone :name="$icone" class="mx-auto h-10 w-10 text-muted" />
    <p class="mt-3 mb-1 text-base font-semibold text-default">{{ $titre }}</p>
    <p class="mb-0 text-sm text-muted">{{ $message }}</p>
</div>
