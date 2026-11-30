<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Session expirée — PV ENEAM</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('template/images/logo-eneam.jpg') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-subtle font-sans text-default antialiased">
        <main class="mx-auto grid min-h-dvh max-w-2xl content-center px-4 py-12 text-center">
            <div class="card mx-auto w-full max-w-xl">
                <div class="card-body p-8">
                    <p class="mb-2 text-[3rem] leading-none font-bold text-warning-darker">419</p>
                    <h1 class="card-title mb-3">Session expirée</h1>
                    <p class="card-subtitle mb-6">La page a expiré pour des raisons de sécurité. Rechargez-la puis réessayez.</p>
                    <x-actions label="Actions de la page" align="center">
                        <x-bouton :href="route('dashboard')">
                            <x-icone name="chevron" class="size-4" />
                            Retour au tableau de bord
                        </x-bouton>
                    </x-actions>
                </div>
            </div>
            <p class="mt-6 mb-0 text-xs text-muted">ENEAM, Gestion des PV de délibération</p>
        </main>
    </body>
</html>
