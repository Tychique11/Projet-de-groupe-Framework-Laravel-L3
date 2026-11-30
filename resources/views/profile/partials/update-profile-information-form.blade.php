<form method="post" action="{{ route('profile.update') }}" class="space-y-6">
    @csrf
    @method('patch')

    <x-champ name="name" label="Nom complet" :valeur="old('name', $user->name)" required autofocus autocomplete="name" />

    <x-champ name="email" label="Adresse électronique" type="email" :valeur="old('email', $user->email)" required autocomplete="username" />

    <div class="flex flex-wrap items-center gap-3" role="group" aria-label="Actions du profil">
        <x-bouton type="submit" couleur="enregistrer">
            <x-icone name="enregistrer" class="size-4" />
            Enregistrer le profil
        </x-bouton>
        @if (session('status') === 'profile-updated')
            <p x-data="{ visible: true }" x-show="visible" x-init="setTimeout(() => visible = false, 2000)" class="mb-0 text-sm text-success" role="status">Enregistré.</p>
        @endif
    </div>
</form>
