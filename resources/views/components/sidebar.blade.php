@php
    $element = 'group flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-default transition-colors hover:bg-neutral/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary';
    $elementActif = ' bg-primary-lighter text-primary-darker';
    $sousElement = 'flex min-h-10 items-center rounded-lg py-2 pe-3 ps-11 text-sm font-medium text-default transition-colors hover:bg-neutral/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary';
    $sousElementActif = ' bg-primary-lighter text-primary-darker';
    $titreSection = 'mb-2 px-3 text-xs font-bold uppercase tracking-widest text-muted';
@endphp
<aside
    id="sidebar"
    class="offcanvas-lg offcanvas-start fixed inset-y-0 start-0 z-30 flex w-(--sidebar-width) flex-col border-e border-default bg-default transition-transform duration-200 lg:sticky lg:top-0 lg:z-auto lg:h-dvh lg:translate-x-0"
    :class="menuOuvert ? 'translate-x-0 show' : '-translate-x-full'"
    tabindex="-1"
    aria-label="Navigation principale"
>
    <div class="flex h-(--topbar-height) shrink-0 items-center gap-2 border-b border-default px-4">
        <button type="button" @click="menuOuvert = false" class="btn btn-icon size-9 shrink-0 p-0 text-default lg:hidden" aria-label="Fermer le menu">
            <x-icone name="fermer" class="size-5" />
        </button>
        <x-logo-rhombus :taille="26" />
    </div>

    <nav class="min-h-0 grow overflow-y-auto px-3 py-5" aria-label="Liens principaux">
        <p class="{{ $titreSection }}">Navigation</p>
        <div class="space-y-1">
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

                <a href="{{ route('pv.depot-multiple') }}" class="{{ $element }}{{ request()->routeIs('pv.depot-multiple') ? $elementActif : '' }}" @if (request()->routeIs('pv.depot-multiple')) aria-current="page" @endif>
                    <x-icone name="pv" class="size-5 shrink-0 {{ request()->routeIs('pv.depot-multiple') ? 'text-primary' : 'text-muted' }}" />
                    <span class="grow">Dépôt multiple</span>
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
        </div>

        @canany(['gerer-utilisateurs', 'gerer-referentiels', 'voir-audit'])
            <div class="mt-6 border-t border-default pt-5">
                <p class="{{ $titreSection }}">Administration</p>
                <div class="space-y-1">
                    @can('gerer-utilisateurs')
                        <a href="{{ route('admin.utilisateurs.index') }}" class="{{ $element }}{{ request()->routeIs('admin.utilisateurs.*') ? $elementActif : '' }}" @if (request()->routeIs('admin.utilisateurs.*')) aria-current="page" @endif>
                            <x-icone name="utilisateurs" class="size-5 shrink-0 {{ request()->routeIs('admin.utilisateurs.*') ? 'text-primary' : 'text-muted' }}" />
                            <span class="grow">Utilisateurs</span>
                        </a>
                    @endcan

                    @can('gerer-referentiels')
                        <a href="{{ route('admin.departements.index') }}" class="{{ $sousElement }}{{ request()->routeIs('admin.departements.*') ? $sousElementActif : '' }}" @if (request()->routeIs('admin.departements.*')) aria-current="page" @endif>Départements</a>
                        <a href="{{ route('admin.filieres.index') }}" class="{{ $sousElement }}{{ request()->routeIs('admin.filieres.*') ? $sousElementActif : '' }}" @if (request()->routeIs('admin.filieres.*')) aria-current="page" @endif>Filières</a>
                        <a href="{{ route('admin.sous-filieres.index') }}" class="{{ $sousElement }}{{ request()->routeIs('admin.sous-filieres.*') ? $sousElementActif : '' }}" @if (request()->routeIs('admin.sous-filieres.*')) aria-current="page" @endif>Sous-filières</a>
                        <a href="{{ route('admin.annees.index') }}" class="{{ $sousElement }}{{ request()->routeIs('admin.annees.*') ? $sousElementActif : '' }}" @if (request()->routeIs('admin.annees.*')) aria-current="page" @endif>Années académiques</a>
                    @endcan

                    @can('voir-audit')
                        <a href="{{ route('admin.audit.index') }}" class="{{ $element }}{{ request()->routeIs('admin.audit.index') ? $elementActif : '' }}" @if (request()->routeIs('admin.audit.index')) aria-current="page" @endif>
                            <x-icone name="audit" class="size-5 shrink-0 {{ request()->routeIs('admin.audit.index') ? 'text-primary' : 'text-muted' }}" />
                            <span class="grow">Journal d'audit</span>
                        </a>
                    @endcan
                </div>
            </div>
        @endcanany
    </nav>

    <div class="shrink-0 border-t border-default px-4 py-4">
        <p class="mb-0 text-xs leading-relaxed text-muted">ENEAM — Cotonou<br>Gestion des procès-verbaux</p>
    </div>
</aside>
