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
    <body class="app-shell bg-subtle font-sans text-default antialiased">
        <main class="mx-auto grid min-h-dvh max-w-[55.375rem] content-center items-center gap-8 px-4 py-12 lg:grid-cols-[1fr_23.5rem] lg:gap-20">
            <div class="text-center lg:text-start">
                <div class="mb-8 flex justify-center lg:justify-start">
                    <x-logo-rhombus :taille="32" />
                </div>
                <h1 class="mb-4 text-[1.75rem] leading-[1.3] font-bold text-default lg:text-[2rem] lg:leading-[1.4]">Gestion des PV de délibération</h1>
                <p class="mb-0 max-w-80 leading-[1.65] text-muted">Connectez-vous pour consulter, déposer et rechercher les procès-verbaux de l'ENEAM.</p>
            </div>

            <div class="card mx-auto w-full max-w-[23.5rem]">
                <div class="card-body p-6">
                    <h2 class="mb-5 text-[1.375rem] leading-tight font-semibold text-default">{{ $titre }}</h2>
                    <x-alerte />
                    {{ $slot }}
                </div>
            </div>
        </main>
    </body>
</html>
