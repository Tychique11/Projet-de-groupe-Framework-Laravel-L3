@props(['name', 'label', 'options' => [], 'vide' => null, 'valeur' => null, 'required' => false, 'aide' => null, 'erreurs' => null, 'id' => null])
@php
    $id = $id ?? $name;
    $messagesErreur = $erreurs ?? $errors->get($name);
@endphp
<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-default">
        {{ $label }}@if ($required)<span class="text-danger" aria-hidden="true"> *</span>@endif
    </label>
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @required($required)
        @if ($messagesErreur) aria-invalid="true" aria-describedby="erreur-{{ $id }}" @endif
        {{ $attributes->except('id')->merge(['class' => 'form-control mt-1' . ($messagesErreur ? ' border-danger' : '')]) }}
    >
        @if ($vide !== null)
            <option value="">{{ $vide }}</option>
        @endif
        @foreach ($options as $cleOption => $libelleOption)
            <option value="{{ $cleOption }}" @selected(old($name, $valeur) == $cleOption)>{{ $libelleOption }}</option>
        @endforeach
    </select>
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
