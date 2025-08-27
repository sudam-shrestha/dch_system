@props(['paginator', 'type'])

<div class="flex justify-center text-sm mb-8">
    <nav aria-label="Pagination">
        <ul class="inline-flex items-center space-x-1">
            <!-- Previous Page Link -->
            @if ($paginator->onFirstPage())
                <li>
                    <span class="pagination-link px-3 py-2 text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed">
                        Previous
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" data-url="{{ $paginator->previousPageUrl() }}" class="pagination-link px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition">
                        Previous
                    </a>
                </li>
            @endif

            <!-- Page Number Links -->
            @foreach ($paginator->links()->elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="px-3 py-2 text-gray-400 bg-gray-100 border border-gray-300 rounded-md">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="px-3 py-2 text-white bg-primary border border-primary rounded-md">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" data-url="{{ $url }}" class="pagination-link px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            <!-- Next Page Link -->
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" data-url="{{ $paginator->nextPageUrl() }}" class="pagination-link px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition">
                        Next
                    </a>
                </li>
            @else
                <li>
                    <span class="pagination-link px-3 py-2 text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed">
                        Next
                    </span>
                </li>
            @endif
        </ul>
    </nav>
</div>