@php
    $element = 'group flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-default transition-colors hover:bg-neutral/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary';
    $elementActif = ' bg-primary-lighter text-primary-darker';
@endphp
<aside
    id="sidebar"
    class="fixed inset-y-0 start-0 z-30 flex w-(--sidebar-width) flex-col border-e border-default bg-default transition-transform duration-200 lg:static lg:z-auto lg:h-dvh"
    :class="menuOuvert ? 'translate-x-0' : '-translate-x-full lg:hidden'"
    tabindex="-1"
    aria-label="Navigation principale"
>
    <div class="flex h-(--topbar-height) shrink-0 items-center gap-2 border-b border-default px-4">
        <button type="button" @click="menuOuvert = false" class="btn btn-icon size-9 shrink-0 p-0 text-default lg:hidden" aria-label="Fermer le menu">
            <x-icone name="fermer" class="size-5" />
        </button>
        <x-logo-rhombus :taille="26" />
    </div>

    <nav class="min-h-0 grow overflow-y-auto px-3 py-6" aria-label="Liens principaux">
        <div class="space-y-1.5">
            <a href="{{ route('dashboard') }}" class="{{ $element }}{{ request()->routeIs('dashboard') ? $elementActif : '' }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                <x-icone name="dashboard" class="size-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-muted' }}" />
                <span class="grow">Tableau de bord</span>
            </a>

            <a href="{{ route('pv.index') }}" class="{{ $element }}{{ request()->routeIs('pv.index') ? $elementActif : '' }}" @if (request()->routeIs('pv.index')) aria-current="page" @endif>
                <x-icone name="recherche" class="size-5 shrink-0 {{ request()->routeIs('pv.index') ? 'text-primary' : 'text-muted' }}" />
                <span class="grow">Rechercher un PV</span>
            </a>

            @can('create', App\Models\Pv::class)
                <a href="{{ route('pv.create') }}" class="{{ $element }}{{ request()->routeIs('pv.create') ? $elementActif : '' }}" @if (request()->routeIs('pv.create')) aria-current="page" @endif>
                    <x-icone name="ajout" class="size-5 shrink-0 {{ request()->routeIs('pv.create') ? 'text-primary' : 'text-muted' }}" />
                    <span class="grow">Déposer un PV</span>
                </a>
            @endcan

            <a href="{{ route('profile.edit') }}" class="{{ $element }}{{ request()->routeIs('profile.edit') ? $elementActif : '' }}" @if (request()->routeIs('profile.edit')) aria-current="page" @endif>
                <x-icone name="profil" class="size-5 shrink-0 {{ request()->routeIs('profile.edit') ? 'text-primary' : 'text-muted' }}" />
                <span class="grow">Mon profil</span>
            </a>

            @can('voir-corbeille')
                <a href="{{ route('pv.corbeille') }}" class="{{ $element }}{{ request()->routeIs('pv.corbeille') ? $elementActif : '' }}" @if (request()->routeIs('pv.corbeille')) aria-current="page" @endif>
                    <x-icone name="corbeille" class="size-5 shrink-0 {{ request()->routeIs('pv.corbeille') ? 'text-primary' : 'text-muted' }}" />
                    <span class="grow">PV supprimés</span>
                </a>
            @endcan

            @can('gerer-utilisateurs')
                <a href="{{ route('admin.utilisateurs.index') }}" class="{{ $element }}{{ request()->routeIs('admin.utilisateurs.*') ? $elementActif : '' }}" @if (request()->routeIs('admin.utilisateurs.*')) aria-current="page" @endif>
                    <x-icone name="utilisateurs" class="size-5 shrink-0 {{ request()->routeIs('admin.utilisateurs.*') ? 'text-primary' : 'text-muted' }}" />
                    <span class="grow">Utilisateurs</span>
                </a>
            @endcan

            @can('gerer-referentiels')
                <a href="{{ route('admin.filieres.index') }}" class="{{ $element }}{{ request()->routeIs('admin.filieres.*') ? $elementActif : '' }}" @if (request()->routeIs('admin.filieres.*')) aria-current="page" @endif>
                    <x-icone name="referentiels" class="size-5 shrink-0 {{ request()->routeIs('admin.filieres.*') ? 'text-primary' : 'text-muted' }}" />
                    <span class="grow">Filières</span>
                </a>
                <a href="{{ route('admin.sous-filieres.index') }}" class="{{ $element }}{{ request()->routeIs('admin.sous-filieres.*') ? $elementActif : '' }}" @if (request()->routeIs('admin.sous-filieres.*')) aria-current="page" @endif>
                    <x-icone name="referentiels" class="size-5 shrink-0 {{ request()->routeIs('admin.sous-filieres.*') ? 'text-primary' : 'text-muted' }}" />
                    <span class="grow">Sous-filières</span>
                </a>
                <a href="{{ route('admin.annees.index') }}" class="{{ $element }}{{ request()->routeIs('admin.annees.*') ? $elementActif : '' }}" @if (request()->routeIs('admin.annees.*')) aria-current="page" @endif>
                    <x-icone name="referentiels" class="size-5 shrink-0 {{ request()->routeIs('admin.annees.*') ? 'text-primary' : 'text-muted' }}" />
                    <span class="grow">Années académiques</span>
                </a>
            @endcan

            @can('voir-audit')
                <a href="{{ route('admin.audit.index') }}" class="{{ $element }}{{ request()->routeIs('admin.audit.index') ? $elementActif : '' }}" @if (request()->routeIs('admin.audit.index')) aria-current="page" @endif>
                    <x-icone name="audit" class="size-5 shrink-0 {{ request()->routeIs('admin.audit.index') ? 'text-primary' : 'text-muted' }}" />
                    <span class="grow">Journal d'audit</span>
                </a>
            @endcan
        </div>
    </nav>

    <div class="shrink-0 border-t border-default px-4 py-4">
        <p class="mb-0 text-xs leading-relaxed text-muted">ENEAM — Cotonou<br>Gestion des procès-verbaux</p>
    </div>
</aside>
