<x-guest-layout titre="Vérification de l'adresse électronique">

    <p class="mb-5 text-sm leading-relaxed text-muted">Vérifiez votre adresse électronique avant de continuer. Si vous n'avez pas reçu le lien, vous pouvez en demander un autre.</p>

    @if (session('status') === 'verification-link-sent')
        <div role="status" class="mb-4 rounded-lg border border-success bg-success-lighter px-4 py-3 text-sm text-success">
            Un nouveau lien de vérification a été envoyé.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <x-actions label="Actions de la vérification">
            <x-bouton type="submit" class="w-full">
                <x-icone name="chevron" class="size-4" />
                Renvoyer le lien de vérification
            </x-bouton>
        </x-actions>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf
        <x-actions label="Actions de la session">
            <x-bouton type="submit" couleur="secondaire" class="w-full">
                <x-icone name="deconnexion" class="size-4" />
                Déconnexion
            </x-bouton>
        </x-actions>
    </form>
</x-guest-layout>
