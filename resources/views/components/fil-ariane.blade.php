@php
    $route = request()->route()?->getName() ?? '';
    $libelles = [
        'dashboard' => 'Tableau de bord',
        'pv.index' => 'Rechercher un PV',
        'pv.create' => 'Déposer un PV',
        'pv.depot-multiple' => 'Dépôt multiple',
        'pv.corbeille' => 'PV supprimés',
        'profile.edit' => 'Mon profil',
        'admin.utilisateurs.index' => 'Utilisateurs',
        'admin.utilisateurs.create' => 'Créer un compte',
        'admin.utilisateurs.edit' => 'Modifier un compte',
        'admin.departements.index' => 'Départements',
        'admin.filieres.index' => 'Filières',
        'admin.sous-filieres.index' => 'Sous-filières',
        'admin.annees.index' => 'Années académiques',
        'admin.audit.index' => "Journal d'audit",
    ];
    $libelle = $libelles[$route] ?? 'Détail';
    if (str_starts_with($route, 'pv.show')) {
        $libelle = 'Détail du PV';
    }
    if (str_starts_with($route, 'pv.edit')) {
        $libelle = 'Modifier le PV';
    }
@endphp
<nav class="mb-3 flex flex-wrap items-center gap-2 text-xs text-muted" aria-label="Fil d'Ariane">
    <a href="{{ route('dashboard') }}" class="text-muted hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary">Accueil</a>
    @if (str_starts_with($route, 'admin.'))
        <span aria-hidden="true">/</span>
        <span>Administration</span>
    @endif
    @if ($libelle !== 'Tableau de bord')
        <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $libelle }}</span>
    @endif
</nav>
