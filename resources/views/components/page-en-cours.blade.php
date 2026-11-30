@props(['titre' => 'Page en cours', 'description' => 'Cette fonctionnalité sera disponible prochainement.'])
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-[2rem] leading-[1.2] font-bold text-default">{{ $titre }}</h2>
    </x-slot>

    <section class="card p-8 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-info-lighter text-info-darker">
            <x-icone name="info" class="h-6 w-6" />
        </span>
        <p class="mt-4 mb-1 text-lg font-semibold text-default">Page en cours de préparation</p>
        <p class="mb-0 text-sm text-muted">{{ $description }}</p>
        <x-actions label="Actions de la page" align="center" class="mt-6" bordure>
            <x-bouton :href="route('dashboard')" couleur="secondaire">
                <x-icone name="chevron" class="size-4" />
                Retour au tableau de bord
            </x-bouton>
        </x-actions>
    </section>
</x-app-layout>
