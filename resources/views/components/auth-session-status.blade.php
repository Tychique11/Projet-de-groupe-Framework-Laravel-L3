@props(['status'])
@if ($status)
    <div {{ $attributes->merge(['class' => 'mb-4 rounded-lg border border-success bg-success-lighter px-4 py-3 text-sm text-success']) }}>
        {{ $status }}
    </div>
@endif
