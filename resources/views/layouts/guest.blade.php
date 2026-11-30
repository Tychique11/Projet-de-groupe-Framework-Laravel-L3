@props(['titre' => 'Connexion'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Connexion à l'espace de gestion des procès-verbaux de l'ENEAM">

        <title>{{ $titre }} — PV ENEAM</title>

        <link rel="icon" type="image/jpeg" href="{{ asset('template/images/logo-eneam.jpg') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-shell font-sans text-default antialiased">
        <main class="layout-guest relative mx-auto grid min-h-dvh max-w-[62rem] content-center items-center gap-10 px-4 py-12 lg:grid-cols-[1.1fr_23.5rem] lg:gap-16">
            <section class="text-center lg:text-start">
                <span class="badge-info inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold">ENEAM · Cotonou</span>

                <div class="mb-8 mt-6 flex justify-center lg:justify-start">
                    <x-logo-rhombus :taille="34" />
                </div>

                <h1 class="mb-4 text-[1.9rem] leading-[1.25] font-bold text-primary-darker lg:text-[2.5rem]">Gestion des PV de délibération</h1>
                <p class="mb-0 max-w-lg leading-[1.7] text-muted">Connectez-vous pour consulter, déposer et rechercher les procès-verbaux de l'ENEAM.</p>

                <ul class="mx-auto mt-8 flex max-w-md list-none flex-col gap-4 p-0 lg:mx-0">
                    <li class="flex items-center gap-3 text-start">
                        <span class="stat-icone shrink-0"><x-icone name="recherche" class="size-5" /></span>
                        <span>
                            <span class="block text-sm font-semibold">Recherche instantanée</span>
                            <span class="block text-xs text-muted">Filtrez par année, filière, niveau ou date.</span>
                        </span>
                    </li>
                    <li class="flex items-center gap-3 text-start">
                        <span class="stat-icone stat-icone-info shrink-0"><x-icone name="fichier" class="size-5" /></span>
                        <span>
                            <span class="block text-sm font-semibold">Dépôt simple ou multiple</span>
                            <span class="block text-xs text-muted">Ajoutez vos procès-verbaux en quelques clics.</span>
                        </span>
                    </li>
                    <li class="flex items-center gap-3 text-start">
                        <span class="stat-icone stat-icone-success shrink-0"><x-icone name="utilisateurs" class="size-5" /></span>
                        <span>
                            <span class="block text-sm font-semibold">Accès sécurisé</span>
                            <span class="block text-xs text-muted">Chaque action est tracée dans le journal d'audit.</span>
                        </span>
                    </li>
                </ul>
            </section>

            <div class="card card-connexion mx-auto w-full max-w-[23.5rem]">
                <div class="card-body p-6 sm:p-7">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="stat-icone"><x-icone name="pv" class="size-6" /></span>
                        <div>
                            <h2 class="mb-0 text-[1.375rem] leading-tight font-semibold text-default">{{ $titre }}</h2>
                            <p class="mb-0 text-xs text-muted">Espace sécurisé</p>
                        </div>
                    </div>
                    <x-alerte />
                    {{ $slot }}
                </div>
            </div>
        </main>
    </body>
</html>
