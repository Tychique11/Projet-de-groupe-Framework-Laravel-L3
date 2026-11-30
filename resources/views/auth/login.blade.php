<x-guest-layout>
    @if ($errors->any())
        <div class="alerte alerte-erreur mb-6 rounded-lg border px-4 py-3 text-sm" role="alert">
            <p class="mb-1 font-semibold">La connexion a échoué.</p>
            <ul class="mb-0 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" x-data="{ visible: false }" class="flex flex-col">
        @csrf

        <x-champ name="email" label="Adresse électronique" type="email" required autofocus autocomplete="username" />

        <div class="mt-6">
            <label for="password" class="block text-sm font-medium text-default">Mot de passe <span class="text-danger" aria-hidden="true"> *</span></label>
            <div class="input-group-icon mt-1">
                <input
                    id="password"
                    name="password"
                    :type="visible ? 'text' : 'password'"
                    type="password"
                    class="form-control form-control-bordered pe-11"
                    autocomplete="current-password"
                    required
                    @if ($errors->has('password')) aria-invalid="true" aria-describedby="erreur-password" @endif
                >
                <button
                    type="button"
                    class="form-control-icon-end flex cursor-pointer text-muted hover:text-default focus:outline-none focus:ring-2 focus:ring-primary"
                    @click="visible = ! visible"
                    :aria-label="visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                >
                    <x-icone name="oeil" class="h-5 w-5" x-show="! visible" />
                    <x-icone name="oeil-barre" class="h-5 w-5" x-show="visible" x-cloak />
                </button>
            </div>
            @error('password')
                <ul id="erreur-password" class="mt-2 space-y-1 text-sm text-danger" role="alert">
                    <li>{{ $message }}</li>
                </ul>
            @enderror
        </div>

        <label for="remember_me" class="mt-6 flex items-center gap-2 text-sm text-default">
            <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
            <span>Se souvenir de moi</span>
        </label>

        <x-actions label="Actions de la connexion" class="mt-6">
            <x-bouton type="submit" class="w-full">
                <x-icone name="chevron" class="size-4" />
                Se connecter
            </x-bouton>
        </x-actions>
    </form>

    <p class="mt-6 mb-0 text-center text-sm text-muted">Mot de passe oublié ? Contactez le directeur adjoint.</p>
</x-guest-layout>
