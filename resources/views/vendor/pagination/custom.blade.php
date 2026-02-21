@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
        <div class="hidden sm:flex"> 
            <p class="text-sm text-gray-700 leading-5">
                Affichage <span class="font-medium">{{ $paginator->firstItem() }}</span> - <span class="font-medium">{{ $paginator->lastItem() }}</span> sur <span class="font-medium">{{ $paginator->total() }}</span>
            </p>
        </div>

        <div>
            <span class="relative z-0 inline-flex shadow-sm rounded-md">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Previous">
                        <span class="relative inline-flex items-center px-3 py-2 rounded-l-md border border-gray-200 bg-white text-sm text-gray-500">&laquo;</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous" class="relative inline-flex items-center px-3 py-2 rounded-l-md border border-gray-200 bg-white text-sm text-gray-700 hover:bg-gray-50">&laquo;</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true"><span class="relative inline-flex items-center px-4 py-2 -ml-px border border-gray-200 bg-white text-sm text-gray-700">{{ $element }}</span></span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"><span class="relative inline-flex items-center px-4 py-2 -ml-px border border-gray-200 bg-blue-600 text-sm text-white">{{ $page }}</span></span>
                            @else
                                <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-2 -ml-px border border-gray-200 bg-white text-sm text-gray-700 hover:bg-gray-50">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next" class="relative inline-flex items-center px-3 py-2 -ml-px rounded-r-md border border-gray-200 bg-white text-sm text-gray-700 hover:bg-gray-50">&raquo;</a>
                @else
                    <span aria-disabled="true" aria-label="Next">
                        <span class="relative inline-flex items-center px-3 py-2 -ml-px rounded-r-md border border-gray-200 bg-white text-sm text-gray-500">&raquo;</span>
                    </span>
                @endif
            </span>
        </div>
    </nav>
@endif
