<x-guest-layout titre="Mot de passe oublié">
    <x-aide route="password.request" />

    <p class="mb-5 text-sm leading-relaxed text-muted">Saisissez votre adresse électronique pour recevoir un lien de réinitialisation.</p>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <x-champ name="email" label="Adresse électronique" type="email" required autofocus autocomplete="email" />

        <x-actions label="Actions du formulaire" align="between" class="mt-6">
            <a href="{{ route('login') }}" class="link-primary text-sm">Retour à la connexion</a>
            <x-bouton type="submit">Envoyer le lien</x-bouton>
        </x-actions>
    </form>
</x-guest-layout>
