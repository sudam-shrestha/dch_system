@if ($drivers->onFirstPage())
    <span class="px-3 py-1"><i class="fa-solid fa-angle-left"></i></span>
@else
    <a href="#" data-url="{{ $drivers->previousPageUrl() }}" class="px-3 py-1 pagination-link"><i class="fa-solid fa-angle-left"></i></a>
@endif
@for ($i = 1; $i <= $drivers->lastPage(); $i++)
    @if ($i == $drivers->currentPage())
        <span class="current px-3 py-1 bg-primary text-white rounded-full">{{ $i }}</span>
    @else
        <a href="#" data-url="{{ $drivers->url($i) }}" class="px-3 py-1 pagination-link">{{ $i }}</a>
    @endif
@endfor
@if ($drivers->hasMorePages())
    <a href="#" data-url="{{ $drivers->nextPageUrl() }}" class="px-3 py-1 pagination-link"><i class="fa-solid fa-angle-right"></i></a>
@else
    <span class="px-3 py-1"><i class="fa-solid fa-angle-right"></i></span>
@endif