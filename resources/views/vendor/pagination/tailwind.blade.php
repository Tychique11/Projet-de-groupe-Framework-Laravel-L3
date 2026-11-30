@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigation des pages" class="flex flex-wrap items-center justify-between gap-4">
        <p class="mb-0 text-sm text-muted">
            Affichage de
            @if ($paginator->firstItem())
                <span class="font-medium text-default">{{ $paginator->firstItem() }}</span> à
                <span class="font-medium text-default">{{ $paginator->lastItem() }}</span>
            @else
                <span class="font-medium text-default">{{ $paginator->count() }}</span>
            @endif
            sur <span class="font-medium text-default">{{ $paginator->total() }}</span>.
        </p>

        <ul class="flex flex-wrap items-center gap-1">
            @if ($paginator->onFirstPage())
                <li><span class="btn btn-outline-neutral min-w-0!" aria-disabled="true"><x-icone name="chevron-gauche" class="size-4" />Précédent</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-outline-neutral min-w-0!"><x-icone name="chevron-gauche" class="size-4" />Précédent</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="inline-flex h-10 items-center px-3 text-sm text-muted">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span aria-current="page" class="btn btn-primary min-w-0!">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="btn btn-outline-neutral min-w-0!" aria-label="Aller à la page {{ $page }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-outline-neutral min-w-0!">Suivant<x-icone name="chevron" class="size-4" /></a></li>
            @else
                <li><span class="btn btn-outline-neutral min-w-0!" aria-disabled="true">Suivant<x-icone name="chevron" class="size-4" /></span></li>
            @endif
        </ul>
    </nav>
@endif
