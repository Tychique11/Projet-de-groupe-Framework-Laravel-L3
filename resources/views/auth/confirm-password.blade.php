<x-guest-layout titre="Confirmation du mot de passe">

    <p class="mb-5 text-sm leading-relaxed text-muted">Confirmez votre mot de passe pour accéder à cette zone sécurisée.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <x-champ name="password" label="Mot de passe" type="password" required autocomplete="current-password" />

        <x-actions label="Actions du formulaire" class="mt-6">
            <x-bouton type="submit" class="w-full">
                <x-icone name="enregistrer" class="size-4" />
                Confirmer
            </x-bouton>
        </x-actions>
    </form>
</x-guest-layout>
