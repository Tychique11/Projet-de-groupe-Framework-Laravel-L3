<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <h2 class="text-[2rem] leading-[1.2] font-bold text-default">Mon profil</h2>
                <p class="mt-2 mb-0 text-muted">Modifiez vos informations personnelles et votre mot de passe.</p>
            </div>
            <x-actions label="Actions du profil">
                <x-bouton :href="route('dashboard')" couleur="secondaire">
                    <x-icone name="chevron" class="size-4" />
                    Retour au tableau de bord
                </x-bouton>
            </x-actions>
        </div>
    </x-slot>

    <div class="grid gap-4 xl:grid-cols-2">
        <x-carte titre="Informations du profil" sous-titre="Nom et adresse électronique">
            @include('profile.partials.update-profile-information-form')
        </x-carte>

        <x-carte titre="Mot de passe" sous-titre="Utilisez un mot de passe long et unique">
            @include('profile.partials.update-password-form')
        </x-carte>
    </div>
</x-app-layout>
