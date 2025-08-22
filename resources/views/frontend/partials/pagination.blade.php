@if ($cars->onFirstPage())
    <span class="px-3 py-1"><i class="fa-solid fa-angle-left"></i></span>
@else
    <a href="#" data-url="{{ $cars->previousPageUrl() }}" class="px-3 py-1 pagination-link"><i class="fa-solid fa-angle-left"></i></a>
@endif

@for ($i = 1; $i <= $cars->lastPage(); $i++)
    @if ($i == $cars->currentPage())
        <span class="current px-3 py-1 bg-primary text-white rounded-full">{{ $i }}</span>
    @else
        <a href="#" data-url="{{ $cars->url($i) }}" class="px-3 py-1 pagination-link">{{ $i }}</a>
    @endif
@endfor

@if ($cars->hasMorePages())
    <a href="#" data-url="{{ $cars->nextPageUrl() }}" class="px-3 py-1 pagination-link"><i class="fa-solid fa-angle-right"></i></a>
@endif