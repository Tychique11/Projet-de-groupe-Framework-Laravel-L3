<form method="post" action="{{ route('profile.update') }}" class="space-y-6">
    @csrf
    @method('patch')

    <x-champ name="name" label="Nom complet" :valeur="old('name', $user->name)" required autofocus autocomplete="name" />

    <x-champ name="email" label="Adresse électronique" type="email" :valeur="old('email', $user->email)" required autocomplete="username" />

    <x-actions label="Actions du profil" bordure>
        <x-bouton type="submit">Enregistrer le profil</x-bouton>
        @if (session('status') === 'profile-updated')
            <p x-data="{ visible: true }" x-show="visible" x-init="setTimeout(() => visible = false, 2000)" class="mb-0 text-sm text-success" role="status">Enregistré.</p>
        @endif
    </x-actions>
</form>
