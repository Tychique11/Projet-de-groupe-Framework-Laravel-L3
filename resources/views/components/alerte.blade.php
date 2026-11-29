@if (session('succes'))
    <div x-data="{ visible: true }" x-show="visible" x-cloak class="alerte alerte-succes mb-4 flex items-start justify-between gap-4 rounded-lg border px-4 py-3 text-sm" role="status">
        <span>{{ session('succes') }}</span>
        <button type="button" @click="visible = false" class="shrink-0 rounded focus:outline-none focus:ring-2 focus:ring-primary" aria-label="Fermer le message">
            <x-icone name="fermer" class="h-4 w-4" />
        </button>
    </div>
@endif
@if (session('erreur'))
    <div x-data="{ visible: true }" x-show="visible" x-cloak class="alerte alerte-erreur mb-4 flex items-start justify-between gap-4 rounded-lg border px-4 py-3 text-sm" role="alert">
        <span>{{ session('erreur') }}</span>
        <button type="button" @click="visible = false" class="shrink-0 rounded focus:outline-none focus:ring-2 focus:ring-primary" aria-label="Fermer le message">
            <x-icone name="fermer" class="h-4 w-4" />
        </button>
    </div>
@endif
@if (session('avertissement'))
    <div x-data="{ visible: true }" x-show="visible" x-cloak class="alerte alerte-avertissement mb-4 flex items-start justify-between gap-4 rounded-lg border px-4 py-3 text-sm" role="status">
        <span>{{ session('avertissement') }}</span>
        <button type="button" @click="visible = false" class="shrink-0 rounded focus:outline-none focus:ring-2 focus:ring-primary" aria-label="Fermer le message">
            <x-icone name="fermer" class="h-4 w-4" />
        </button>
    </div>
@endif
