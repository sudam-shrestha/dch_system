@props(['paginator', 'type'])

<div class="flex flex-col items-center md:flex-row md:justify-between my-6 sm:my-8 w-full">
    <!-- Item count display -->
    <div class="text-sm sm:text-md font-semibold text-gray-700 mb-4 md:mb-0">
        Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} 
        @if ($type === 'liked_vehicles')
            Liked Vehicles
        @elseif ($type === 'liked_drivers')
            Liked Drivers
        @elseif ($type === 'driver_bookings')
            Driver Bookings
        @elseif ($type === 'vehicle_bookings')
            Vehicle Bookings
        @else 
            {{ Str::plural($type, $paginator->total()) }}
        @endif
    </div>

    <!-- Pagination links -->
    <nav class="flex" aria-label="Pagination">
        <ul class="inline-flex items-center space-x-1 sm:space-x-2">
            <!-- Previous Page Link -->
            @if ($paginator->onFirstPage())
                <li>
                    <span class="pagination-link px-2 sm:px-3 py-1 sm:py-2 text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed text-sm">
                        Previous
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" data-url="{{ $paginator->previousPageUrl() }}" class="pagination-link px-2 sm:px-3 py-1 sm:py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition text-sm">
                        Previous
                    </a>
                </li>
            @endif

            <!-- Page Number Links -->
            @foreach ($paginator->links()->elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="px-2 sm:px-3 py-1 sm:py-2 text-gray-400 bg-gray-100 border border-gray-300 rounded-md text-sm">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="px-2 sm:px-3 py-1 sm:py-2 text-white bg-primary border border-primary rounded-md text-sm">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" data-url="{{ $url }}" class="pagination-link px-2 sm:px-3 py-1 sm:py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition text-sm">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            <!-- Next Page Link -->
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" data-url="{{ $paginator->nextPageUrl() }}" class="pagination-link px-2 sm:px-3 py-1 sm:py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition text-sm">
                        Next
                    </a>
                </li>
            @else
                <li>
                    <span class="pagination-link px-2 sm:px-3 py-1 sm:py-2 text-gray-400 bg-gray-100 border border-gray-300 rounded-md cursor-not-allowed text-sm">
                        Next
                    </span>
                </li>
            @endif
        </ul>
    </nav>
</div>