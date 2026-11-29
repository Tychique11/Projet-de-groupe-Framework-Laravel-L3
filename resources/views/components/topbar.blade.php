<header class="sticky top-0 z-10 flex h-(--topbar-height) items-center gap-4 border-b border-default bg-default px-4 sm:px-6 lg:px-8">
    <button type="button" @click.stop="menuOuvert = ! menuOuvert" :aria-expanded="menuOuvert" aria-controls="sidebar" aria-label="Afficher ou masquer le menu" class="btn btn-icon size-auto p-0 text-muted transition-colors hover:text-default">
        <x-icone name="menu" class="size-5" />
    </button>

    <h1 class="sr-only">Gestion des PV</h1>

    <div class="ms-auto" x-data="{ ouvert: false }" @keydown.escape.window="ouvert = false">
        <button type="button" @click.stop="ouvert = ! ouvert" :aria-expanded="ouvert" aria-haspopup="true" aria-label="Compte de {{ Auth::user()->name }}" class="flex size-11 items-center justify-center rounded-full text-default transition-transform duration-150 hover:scale-105 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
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
