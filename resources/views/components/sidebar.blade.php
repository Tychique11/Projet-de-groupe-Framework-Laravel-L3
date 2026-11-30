@php
    $element = 'sidebar-link group flex min-h-11 items-center gap-3 rounded-[10px] px-3 py-2.5 text-sm font-medium transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-light';
    $elementActif = ' sidebar-link-actif';
@endphp
<aside
    id="sidebar"
    class="fixed inset-y-0 start-0 z-30 flex w-(--sidebar-width) flex-col border-e border-default bg-default transition-transform duration-200 lg:static lg:z-auto lg:min-h-dvh lg:self-stretch"
    :class="menuOuvert ? 'translate-x-0' : '-translate-x-full lg:hidden'"
    tabindex="-1"
    aria-label="Navigation principale"
>
    <div class="sidebar-header flex min-h-(--topbar-height) shrink-0 items-center gap-2 border-b border-white/10 px-4 py-3">
        <button type="button" @click="menuOuvert = false" class="btn btn-icon size-9 shrink-0 p-0 text-white/80 hover:text-white lg:hidden" aria-label="Fermer le menu">
            <x-icone name="fermer" class="size-5" />
        </button>
        <div class="min-w-0">
            <x-logo-rhombus :taille="28" />
            <p class="sidebar-tagline">Espace de gestion des PV</p>
        </div>
    </div>

    <nav class="min-h-0 grow overflow-y-auto px-3 py-5" aria-label="Liens principaux">
        <div class="sidebar-groupe space-y-1">
            <a href="{{ route('dashboard') }}" class="{{ $element }}{{ request()->routeIs('dashboard') ? $elementActif : '' }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                <x-icone name="dashboard" class="size-5 shrink-0" />
                <span class="grow">Tableau de bord</span>
            </a>

            <a href="{{ route('pv.index') }}" class="{{ $element }}{{ request()->routeIs('pv.index') ? $elementActif : '' }}" @if (request()->routeIs('pv.index')) aria-current="page" @endif>
                <x-icone name="recherche" class="size-5 shrink-0" />
                <span class="grow">Rechercher un PV</span>
            </a>

            @can('create', App\Models\Pv::class)
                <a href="{{ route('pv.create') }}" class="{{ $element }}{{ request()->routeIs('pv.create') ? $elementActif : '' }}" @if (request()->routeIs('pv.create')) aria-current="page" @endif>
                    <x-icone name="ajout" class="size-5 shrink-0" />
                    <span class="grow">Déposer un PV</span>
                </a>
            @endcan

            <a href="{{ route('profile.edit') }}" class="{{ $element }}{{ request()->routeIs('profile.edit') ? $elementActif : '' }}" @if (request()->routeIs('profile.edit')) aria-current="page" @endif>
                <x-icone name="profil" class="size-5 shrink-0" />
                <span class="grow">Mon profil</span>
            </a>

            @can('voir-corbeille')
                <a href="{{ route('pv.corbeille') }}" class="{{ $element }}{{ request()->routeIs('pv.corbeille') ? $elementActif : '' }}" @if (request()->routeIs('pv.corbeille')) aria-current="page" @endif>
                    <x-icone name="corbeille" class="size-5 shrink-0" />
                    <span class="grow">PV supprimés</span>
                </a>
            @endcan
        </div>

        @can('gerer-utilisateurs')
            <div class="sidebar-separateur" aria-hidden="true"></div>
        @endcan

        <div class="sidebar-groupe space-y-1">
            @can('gerer-utilisateurs')
                <a href="{{ route('admin.utilisateurs.index') }}" class="{{ $element }}{{ request()->routeIs('admin.utilisateurs.*') ? $elementActif : '' }}" @if (request()->routeIs('admin.utilisateurs.*')) aria-current="page" @endif>
                    <x-icone name="utilisateurs" class="size-5 shrink-0" />
                    <span class="grow">Utilisateurs</span>
                </a>
            @endcan

            @can('gerer-referentiels')
                <a href="{{ route('admin.filieres.index') }}" class="{{ $element }}{{ request()->routeIs('admin.filieres.*') ? $elementActif : '' }}" @if (request()->routeIs('admin.filieres.*')) aria-current="page" @endif>
                    <x-icone name="referentiels" class="size-5 shrink-0" />
                    <span class="grow">Filières</span>
                </a>
                <a href="{{ route('admin.sous-filieres.index') }}" class="{{ $element }}{{ request()->routeIs('admin.sous-filieres.*') ? $elementActif : '' }}" @if (request()->routeIs('admin.sous-filieres.*')) aria-current="page" @endif>
                    <x-icone name="referentiels" class="size-5 shrink-0" />
                    <span class="grow">Sous-filières</span>
                </a>
                <a href="{{ route('admin.annees.index') }}" class="{{ $element }}{{ request()->routeIs('admin.annees.*') ? $elementActif : '' }}" @if (request()->routeIs('admin.annees.*')) aria-current="page" @endif>
                    <x-icone name="referentiels" class="size-5 shrink-0" />
                    <span class="grow">Années académiques</span>
                </a>
            @endcan

            @can('voir-audit')
                <a href="{{ route('admin.audit.index') }}" class="{{ $element }}{{ request()->routeIs('admin.audit.index') ? $elementActif : '' }}" @if (request()->routeIs('admin.audit.index')) aria-current="page" @endif>
                    <x-icone name="audit" class="size-5 shrink-0" />
                    <span class="grow">Journal d'audit</span>
                </a>
            @endcan
        </div>
    </nav>

    <div class="sidebar-pied mt-auto shrink-0 border-t border-white/10 px-4 py-4">
        <div class="flex items-center gap-3 rounded-[10px] border border-white/10 bg-white/5 px-3 py-2.5">
            <span class="sidebar-pied-icone grid size-9 shrink-0 place-items-center rounded-lg bg-white/10">
                <x-icone name="pv" class="size-5" />
            </span>
            <div class="min-w-0">
                <p class="sidebar-pied-titre">ENEAM — Cotonou</p>
                <p class="sidebar-pied-sous-titre">Gestion des procès-verbaux</p>
            </div>
        </div>
    </div>
</aside>
