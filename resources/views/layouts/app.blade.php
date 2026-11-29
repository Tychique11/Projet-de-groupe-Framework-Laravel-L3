<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Gestion et recherche des procès-verbaux de délibération de l'ENEAM">

        <title>PV ENEAM — Gestion des procès-verbaux</title>

        <link rel="icon" type="image/jpeg" href="{{ asset('template/images/logo-eneam.jpg') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-shell bg-subtle font-sans text-default antialiased">
        <div
            x-data="{ menuOuvert: false }"
            x-init="menuOuvert = window.innerWidth >= 1024"
            @ouvrir-menu.window="menuOuvert = true"
            @keydown.escape.window="menuOuvert = false"
            class="min-h-dvh bg-subtle"
        >
            <div x-show="menuOuvert" x-cloak @click="menuOuvert = false" class="fixed inset-0 z-20 bg-neutral/40 lg:hidden" aria-hidden="true"></div>

            <div class="transition-[grid-template-columns] duration-200 lg:grid" :class="menuOuvert ? 'lg:grid-cols-[var(--sidebar-width)_1fr]' : 'lg:grid-cols-[1fr]'">
                <x-sidebar />

                <div class="flex min-h-dvh min-w-0 flex-col" @click="menuOuvert = false">
                    <x-topbar />

                    @isset($header)
                        <header class="border-b border-default bg-default px-4 py-8 sm:px-6 lg:px-8">
                            <div class="mx-auto w-full max-w-7xl">
                                <x-fil-ariane />
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <main class="grow p-5 sm:p-8 lg:p-10">
                        <div class="mx-auto w-full max-w-7xl">
                            <x-alerte />
                            {{ $slot }}
                        </div>
                    </main>

                    <footer class="mt-auto flex flex-col items-center justify-between gap-2 px-4 pb-6 text-muted sm:flex-row sm:px-6 lg:px-8">
                        <p class="mb-0">ENEAM, Gestion des PV de délibération</p>
                        <p class="mb-0">{{ now()->year }}</p>
                    </footer>
                </div>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
