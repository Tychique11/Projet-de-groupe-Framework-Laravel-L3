<header class="sticky top-0 z-10 flex h-(--topbar-height) items-center gap-4 border-b border-default bg-default px-4 sm:px-6 lg:px-8">
    <button type="button" @click="$dispatch('ouvrir-menu')" class="btn btn-icon size-auto p-0 text-muted lg:hidden" aria-label="Ouvrir le menu" aria-controls="sidebar">
        <x-icone name="menu" />
    </button>

    <h1 class="sr-only">Gestion des PV</h1>
    <p class="hidden text-sm text-muted sm:block">Espace de gestion des procès-verbaux</p>

    <div class="ms-auto flex items-center gap-3 lg:-me-2">
        <div class="hidden text-end leading-tight sm:block">
            <span class="block text-sm text-default">{{ Auth::user()->name }}</span>
            <span class="block text-xs text-muted">
                @can('gerer-utilisateurs')
                    Directeur adjoint
                @else
                    Chef de département
                @endcan
            </span>
        </div>
        <span class="badge badge-secondary size-8 justify-center p-0 text-xs font-semibold" aria-hidden="true">{{ substr(Auth::user()->name, 0, 1) }}</span>
        <a href="{{ route('profile.edit') }}" class="btn btn-icon size-auto p-0 text-muted hover:text-default" aria-label="Mon profil">
            <x-icone name="profil" />
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-neutral min-w-0!" aria-label="Déconnexion">
                <x-icone name="deconnexion" />
                <span class="hidden md:inline">Déconnexion</span>
            </button>
        </form>
    </div>
</header>
