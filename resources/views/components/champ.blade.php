@props(['name', 'label', 'type' => 'text', 'valeur' => null, 'options' => [], 'required' => false, 'aide' => null, 'vide' => null, 'erreurs' => null])
@php
    $messagesErreur = $erreurs ?? $errors->get($name);
    $id = $attributes->get('id') ?? $name;
    $base = 'form-control mt-1' . ($messagesErreur ? ' border-danger' : '');
@endphp
@if ($type === 'select')
    <x-select
        :name="$name"
        :label="$label"
        :options="$options"
        :vide="$vide"
        :valeur="$valeur"
        :required="$required"
        :aide="$aide"
        :erreurs="$messagesErreur"
        :id="$id"
        {{ $attributes->except('id') }}
    />
@else
    <div>
        <label for="{{ $id }}" class="block text-sm font-medium text-default">
            {{ $label }}@if ($required)<span class="text-danger" aria-hidden="true"> *</span>@endif
        </label>
        @if ($type === 'textarea')
            <textarea id="{{ $id }}" name="{{ $name }}" rows="4" @required($required) @if ($messagesErreur) aria-invalid="true" aria-describedby="erreur-{{ $id }}" @endif {{ $attributes->except('id')->merge(['class' => $base]) }}>{{ old($name, $valeur) }}</textarea>
        @elseif ($type === 'file')
            <input id="{{ $id }}" name="{{ $name }}" type="file" @required($required) @if ($messagesErreur) aria-invalid="true" aria-describedby="erreur-{{ $id }}" @endif {{ $attributes->except('id')->merge(['class' => $base]) }}>
        @else
            <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password') value="{{ old($name, $valeur) }}" @endif @required($required) @if ($messagesErreur) aria-invalid="true" aria-describedby="erreur-{{ $id }}" @endif {{ $attributes->except('id')->merge(['class' => $base]) }}>
        @endif
        @if ($aide)
            <p class="mt-1 text-xs text-muted">{{ $aide }}</p>
        @endif
        @if ($messagesErreur)
            <ul id="erreur-{{ $id }}" class="mt-2 space-y-1 text-sm text-danger" role="alert">
                @foreach ($messagesErreur as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
