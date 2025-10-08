@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-center mt-6">
        <ul class="flex flex-wrap gap-2">

            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="px-4 py-2 bg-gray-300 text-gray-500 rounded cursor-not-allowed">Prev</li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded transition">Prev</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-4 py-2 text-gray-500">{{ $element }}</li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="px-4 py-2 bg-blue-500 text-white rounded font-bold">{{ $page }}</li>
                        @else
                            <li>
                                <a href="{{ $url }}"
                                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded transition">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded transition">Next</a>
                </li>
            @else
                <li class="px-4 py-2 bg-gray-300 text-gray-500 rounded cursor-not-allowed">Next</li>
            @endif

        </ul>
    </nav>
@endif
