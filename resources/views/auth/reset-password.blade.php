<x-guest-layout titre="Nouveau mot de passe">

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-champ name="email" label="Adresse électronique" type="email" :valeur="old('email', $request->email)" required autofocus autocomplete="username" />

        <div class="mt-4">
            <x-champ name="password" label="Nouveau mot de passe" type="password" required autocomplete="new-password" />
        </div>

        <div class="mt-4">
            <x-champ name="password_confirmation" label="Confirmer le mot de passe" type="password" required autocomplete="new-password" />
        </div>

        <x-actions label="Actions du formulaire" class="mt-6">
            <x-bouton type="submit" class="w-full">
                <x-icone name="restaurer" class="size-4" />
                Réinitialiser le mot de passe
            </x-bouton>
        </x-actions>
    </form>
</x-guest-layout>
