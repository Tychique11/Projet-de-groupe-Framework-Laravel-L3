<x-guest-layout titre="Mot de passe oublié">

    <p class="mb-5 text-sm leading-relaxed text-muted">Saisissez votre adresse électronique pour recevoir un lien de réinitialisation.</p>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <x-champ name="email" label="Adresse électronique" type="email" required autofocus autocomplete="email" />

        <x-actions label="Actions du formulaire" align="between" class="mt-6">
            <x-bouton :href="route('login')" couleur="secondaire">
                <x-icone name="chevron" class="size-4" />
                Retour à la connexion
            </x-bouton>
            <x-bouton type="submit">
                <x-icone name="chevron" class="size-4" />
                Envoyer le lien
            </x-bouton>
        </x-actions>
    </form>
</x-guest-layout>
