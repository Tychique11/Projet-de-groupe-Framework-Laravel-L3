<section>
    <header>
        <h3 class="text-lg font-semibold text-default">Modifier le mot de passe</h3>
        <p class="mt-1 text-sm text-muted">Utilisez un mot de passe long et unique pour protéger votre compte.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <x-champ name="current_password" label="Mot de passe actuel" type="password" autocomplete="current-password" :erreurs="$errors->updatePassword->get('current_password')" />

        <x-champ name="password" label="Nouveau mot de passe" type="password" autocomplete="new-password" :erreurs="$errors->updatePassword->get('password')" />

        <x-champ name="password_confirmation" label="Confirmer le nouveau mot de passe" type="password" autocomplete="new-password" :erreurs="$errors->updatePassword->get('password_confirmation')" />

        <div class="flex flex-wrap items-center gap-3" role="group" aria-label="Actions du mot de passe">
            <x-bouton type="submit" couleur="modifier">
                <x-icone name="modifier" class="size-4" />
                Modifier le mot de passe
            </x-bouton>
            @if (session('status') === 'password-updated')
                <p x-data="{ visible: true }" x-show="visible" x-init="setTimeout(() => visible = false, 2000)" class="text-sm text-success">Enregistré.</p>
            @endif
        </div>
    </form>
</section>
