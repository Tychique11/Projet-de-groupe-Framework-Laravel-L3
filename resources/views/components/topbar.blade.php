<header class="topbar sticky top-0 z-10 flex h-(--topbar-height) items-center gap-4 border-b px-4 sm:px-6 lg:px-8">
    <div class="flex shrink-0 items-center border-e border-default pe-3 sm:pe-4">
        <button
            type="button"
            @click.stop="menuOuvert = ! menuOuvert"
            :aria-expanded="menuOuvert"
            :class="{ 'menu-bascule-ouvert': menuOuvert }"
            aria-controls="sidebar"
            aria-label="Afficher ou masquer le menu"
            class="menu-bascule flex size-11 flex-col items-center justify-center gap-1 rounded-[10px] border focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
        </button>
    </div>

    <h1 class="sr-only">Gestion des PV</h1>

    <div class="ms-auto" x-data="{ ouvert: false }" @keydown.escape.window="ouvert = false">
        <button type="button" @click.stop="ouvert = ! ouvert" :aria-expanded="ouvert" aria-haspopup="true" aria-label="Compte de {{ Auth::user()->name }}" class="topbar-avatar flex size-11 items-center justify-center rounded-full transition-transform duration-150 hover:scale-105 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <x-icone name="profil" class="size-10" />
        </button>

        <div x-show="ouvert" x-cloak @click.outside="ouvert = false" class="absolute end-4 top-(--topbar-height) z-20 w-64 rounded-lg border border-default bg-default p-4 shadow-lg sm:end-8">
            <p class="mb-1 text-sm font-semibold text-default">{{ Auth::user()->name }}</p>
            <p class="mb-4 text-xs text-muted">{{ Auth::user()->role->libelle() }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-md border-0 bg-transparent px-3 py-1.5 text-xs font-medium text-muted transition-all duration-150 hover:scale-105 hover:bg-danger-lighter hover:text-danger-darker focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-danger">
                    <x-icone name="deconnexion" class="size-4" />
                    Déconnexion
                </button>
            </form>
        </div>
    </div>
</header>
