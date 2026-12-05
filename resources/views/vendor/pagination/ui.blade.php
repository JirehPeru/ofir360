@if ($paginator->hasPages())
<nav role="navigation" aria-label="Paginación" class="flex flex-col sm:flex-row items-center justify-between gap-3 px-4 py-3 border-t border-slate-100 text-sm text-slate-600">
    <p>Mostrando <span class="font-semibold text-slate-900">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span> de <span class="font-semibold text-slate-900">{{ $paginator->total() }}</span></p>
    <ul class="flex items-center gap-1">
        @if ($paginator->onFirstPage())
            <li><span class="h-9 px-3 inline-flex items-center rounded-lg text-slate-300 cursor-not-allowed">Anterior</span></li>
        @else
            <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="h-9 px-3 inline-flex items-center rounded-lg hover:bg-slate-100 font-medium">Anterior</a></li>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <li><span class="h-9 w-9 inline-flex items-center justify-center text-slate-400">…</span></li>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    <li class="hidden sm:block">
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="h-9 w-9 inline-flex items-center justify-center rounded-lg bg-slate-900 text-white font-semibold">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="h-9 w-9 inline-flex items-center justify-center rounded-lg hover:bg-slate-100 font-medium">{{ $page }}</a>
                        @endif
                    </li>
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" class="h-9 px-3 inline-flex items-center rounded-lg hover:bg-slate-100 font-medium">Siguiente</a></li>
        @else
            <li><span class="h-9 px-3 inline-flex items-center rounded-lg text-slate-300 cursor-not-allowed">Siguiente</span></li>
        @endif
    </ul>
</nav>
@endif
