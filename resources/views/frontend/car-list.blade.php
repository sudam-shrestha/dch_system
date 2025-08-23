<x-frontend-layout>
    <section class="bg-gray-100 min-h-screen py-10">
        <div class="container mx-auto px-4">
            <p class="text-lg text-gray-700 mb-6">Browse through our verified professional cars and find the right match for your journey.</p>
            <div class="py-6">
                <form id="car-search" class="flex flex-col md:flex-row justify-between items-center gap-4">
                    @csrf
                    <label for="search" class="sr-only">Search</label>
                    <div class="w-full bg-white px-3 py-2 rounded-lg border flex items-center">
                        <span><i class="fa-solid fa-magnifying-glass text-gray-400"></i></span>
                        <input type="text" id="search" name="search" class="border-none focus:outline-none focus:ring-0 w-full pl-2" placeholder="Search by location or name">
                    </div>
                    <button type="submit" class="text-white bg-primary px-6 py-2 rounded-lg hover:bg-primary transition w-full md:w-auto">Search</button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- Filters -->
                <div class="col-span-1 md:col-span-3">
                    <div class="bg-white rounded-xl border shadow-sm">
                        <div class="py-4 px-6 border-b">
                            <p class="text-2xl font-semibold text-gray-800">Filters</p>
                        </div>
                        <div class="p-6">
                            <form id="filter-form" method="POST">
                                @csrf
                                <!-- Seating Capacity -->
                                <div class="flex flex-col mb-6">
                                    <p class="font-semibold py-2 text-gray-700">Seating Capacity</p>
                                    <select name="seat" class="border border-gray-400 rounded-md p-2 text-sm text-gray-600 focus:ring-2 focus:ring-[var(--primary)] focus:border-[var(--primary)]">
                                        <option value="">All Seats</option>
                                        @foreach (['2', '4', '5', '7', '8'] as $seat)
                                            <option value="{{ $seat }}">{{ $seat }} Seats</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Fuel Type -->
                                <div class="flex flex-col mb-6">
                                    <p class="font-semibold py-2 text-gray-700">Fuel Type</p>
                                    <select name="fuel_type" class="border border-gray-400 rounded-md p-2 text-sm text-gray-600 focus:ring-2 focus:ring-[var(--primary)] focus:border-[var(--primary)]">
                                        <option value="">All Fuel Types</option>
                                        @foreach (['Petrol', 'Diesel', 'Electric', 'Hybrid'] as $fuel)
                                            <option value="{{ $fuel }}">{{ $fuel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Transmission -->
                                <div class="flex flex-col mb-6">
                                    <p class="font-semibold py-2 text-gray-700">Transmission</p>
                                    <select name="transmission" class="border border-gray-400 rounded-md p-2 text-sm text-gray-600 focus:ring-2 focus:ring-[var(--primary)] focus:border-[var(--primary)]">
                                        <option value="">All Transmissions</option>
                                        @foreach (['Manual', 'Automatic'] as $trans)
                                            <option value="{{ $trans }}">{{ $trans }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Vehicle Type -->
                                <div class="flex flex-col mb-6">
                                    <p class="font-semibold py-2 text-gray-700">Vehicle Type</p>
                                    @foreach ($v_types as $type)
                                        <label class="flex py-2 items-center hover:bg-gray-100 rounded-md transition cursor-pointer">
                                            <input type="radio" name="v_type" value="{{ $type->id }}" class="hidden peer">
                                            <div class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-[var(--primary)] peer-checked:bg-[var(--primary)] bg-white transition">
                                                <i class="fa-solid fa-check text-white text-xs"></i>
                                            </div>
                                            <div class="pl-3">
                                                <span class="text-sm text-gray-600">{{ $type->name }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                   <!-- Price Range -->
                                <div class="flex flex-col mb-6" 
                                     x-data="{ 
                                         price: 1000, 
                                         min: 500, 
                                         max: 5000, 
                                         showTooltip: false 
                                     }">
                                    <p class="font-semibold py-2 text-gray-700">Price Range</p>
                                    <div class="relative w-full">
                                        <template x-if="showTooltip">
                                            <div class="absolute -top-8 transform -translate-x-1/2 transition-opacity duration-200"
                                                 :style="`left: calc(${(price - min) / (max - min) * 100}% )`">
                                                <div class="bg-primary text-white text-xs px-2 py-1 rounded-md shadow">
                                                    Rs <span x-text="price"></span>
                                                </div>
                                                <div class="w-2 h-2 bg-primary rotate-45 mx-auto -mt-1"></div>
                                            </div>
                                        </template>
                                        <input type="range" 
                                               :min="min" 
                                               :max="max" 
                                               x-model="price"
                                               @input.debounce.300ms="$dispatch('input-changed')"
                                               @mouseenter="showTooltip = true"
                                               @mouseleave="showTooltip = false"
                                               class="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer
                                                      [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4 
                                                      [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:bg-[var(--primary)]
                                                      [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:shadow-md
                                                      [&::-moz-range-thumb]:bg-[var(--primary)] [&::-moz-range-thumb]:rounded-full 
                                                      [&::-moz-range-thumb]:w-4 [&::-moz-range-thumb]:h-4">
                                    </div>
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="text-sm text-gray-600">Rs <span x-text="min"></span></span>
                                        <span class="text-sm text-gray-600">Rs <span x-text="max"></span></span>
                                    </div>
                                    <input type="hidden" name="price_value" x-bind:value="price">
                                </div>

                                <!-- Rating -->
                                <div class="flex flex-col mb-6">
                                    <p class="font-semibold py-2 text-gray-700">Rating</p>
                                    @foreach ([5, 4, 3, 2.5, 2, 1.5, 1] as $rating)
                                        <label class="flex py-2 items-center hover:bg-gray-100 rounded-md transition cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $rating }}" class="hidden peer">
                                            <div class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-[var(--primary)] peer-checked:bg-[var(--primary)] bg-white transition">
                                                <i class="fa-solid fa-check text-white text-xs"></i>
                                            </div>
                                            <div class="flex items-center justify-between w-full pl-3">
                                                <div class="flex items-center space-x-1">
                                                    @for ($i = 0; $i < floor($rating); $i++)
                                                        <svg class="w-4 h-4 fill-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                        </svg>
                                                    @endfor
                                                    @if ($rating - floor($rating) >= 0.5)
                                                        <svg class="w-4 h-4 fill-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                                            <path d="M5.354 15.146c-.178.09-.378-.067-.346-.267l.746-4.258L2.53 7.686c-.149-.142-.071-.4.127-.428l4.41-.626L8.69.857c.09-.176.33-.176.418 0l1.965 3.894 4.41.626c.198.028.275.286.127.428l-3.162 3.02.746 4.258c.032.2-.162.356-.346.267L8 12.863V.857a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v12.006z"/>
                                                        </svg>
                                                    @endif
                                                    @for ($i = ceil($rating); $i < 5; $i++)
                                                        <svg class="w-4 h-4 fill-none stroke-gray-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                        </svg>
                                                    @endfor
                                                </div>
                                                <span class="text-sm text-gray-600">{{ $rating }} Star{{ $rating == 1 ? '' : 's' }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                             

                                <!-- Status -->
                                <div class="flex flex-col mb-6">
                                    <p class="font-semibold py-2 text-gray-700">Status</p>
                                    @foreach (['active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                                        <label class="flex py-2 items-center hover:bg-gray-100 rounded-md transition cursor-pointer">
                                            <input type="radio" name="status" value="{{ $value }}" class="hidden peer">
                                            <div class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-[var(--primary)] peer-checked:bg-[var(--primary)] bg-white transition">
                                                <i class="fa-solid fa-check text-white text-xs"></i>
                                            </div>
                                            <div class="pl-3">
                                                <span class="text-sm text-gray-600">{{ $label }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                <!-- Buttons -->
                                <div class="flex justify-between mt-4">
                                    <a href="{{ route('cars.index') }}" class="border border-gray-400 px-4 py-2 rounded-md text-sm text-gray-600 hover:bg-gray-100 transition" id="clear-filters">Clear All</a>
                                    <button type="submit" class="px-4 py-2 text-white bg-primary rounded-md text-sm hover:bg-primary transition">Apply</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Car List -->
                <div class="col-span-1 md:col-span-9">
                    <div class="flex flex-col md:flex-row items-center justify-between mb-6">
                        <div class="w-full md:w-1/2 bg-white border px-4 py-2 rounded-md text-sm text-gray-600" id="cars-found">
                            {{ $cars_found }}
                        </div>
                        <div class="w-full md:w-1/2 flex items-center justify-between mt-4 md:mt-0">
                            <div class="flex items-center">
                                <span class="text-sm text-gray-600 mr-2">View:</span>
                                <div class="bg-gray-200 p-1 rounded mx-1 cursor-pointer hover:bg-gray-300 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="M5 11q-.402 0-.701-.299T4 10V5q0-.402.299-.701T5 4h5q.402 0 .701.299T11 5v5q0 .402-.299.701T10 11zm0 9q-.402 0-.701-.299T4 19v-5q0-.402.299-.701T5 13h5q.402 0 .701.299T11 14v5q0 .402-.299.701T10 20zm9-9q-.402 0-.701-.299T13 10V5q0-.402.299-.701T14 4h5q.402 0 .701.299T20 5v5q0 .402-.299.701T19 11zm0 9q-.402 0-.701-.299T13 19v-5q0-.402.299-.701T14 13h5q.402 0 .701.299T20 14v5q0 .402-.299.701T19 20zM5 10h5V5H5zm9 0h5V5h-5zm0 9h5v-5h-5zm-9 0h5v-5H5zm5-9" stroke-width="0.2" stroke="currentColor" />
                                    </svg>
                                </div>
                                <div class="bg-gray-200 p-1 rounded mx-1 cursor-pointer hover:bg-gray-300 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="M5.616 10.635q-.691 0-1.153-.463T4 9.019V5.616q0-.691.463-1.153T5.616 4h12.769q.69 0 1.153.463T20 5.616v3.403q0 .69-.462 1.153t-1.153.463zm0-1h12.769q.269 0 .442-.173T19 9.019V5.616q0-.27-.173-.443T18.385 5H5.615q-.269 0-.442.173T5 5.616v3.403q0 .27.173.443t.443.173m0 10.365q-.691 0-1.153-.462T4 18.384V15q0-.69.463-1.153t1.153-.462h12.769q.69 0 1.153.462T20 15v3.385q0 .69-.462 1.152T18.384 20zm0-1h12.769q.269 0 .442-.173t.173-.442V15q0-.27-.173-.442q-.173-.173-.442-.173H5.615q-.269 0-.442.173T5 15v3.385q0 .269.173.442t.443.173M5 9.635V5zM5 19v-4.615z" stroke-width="0.2" stroke="currentColor" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <form id="sort-form">
                                    <label for="sort" class="text-sm text-gray-600">Sort by:</label>
                                    <select name="sort" id="sort" class="bg-primary text-white rounded-md p-2 text-sm h-10 focus:ring-2 focus:ring-[var(--primary)] focus:border-[var(--primary)]">
                                        <option value="" class="bg-white text-black">Recommended</option>
                                        <option value="asc" class="bg-white text-black">A to Z</option>
                                        <option value="desc" class="bg-white text-black">Z to A</option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div id="car-list" class="grid grid-cols-1 md:grid-cols-12 gap-6 py-6">
                        <!-- Skeleton Loader -->
                        <div id="car-list-skeleton" class="grid grid-cols-1 md:grid-cols-12 gap-6 col-span-full hidden">
                            @for ($i = 0; $i < 6; $i++)
                                <div class="col-span-1 md:col-span-4">
                                    <div class="flex flex-col items-center bg-white rounded-xl shadow-sm border">
                                        <div class="relative overflow-hidden bg-gray-200 aspect-[5/3] rounded-t-xl w-full animate-pulse"></div>
                                        <div class="flex flex-col w-full p-4 gap-4 bg-white rounded-b-xl">
                                            <div class="flex justify-between w-full">
                                                <div class="h-6 w-3/4 mx-2 bg-gray-200 rounded animate-pulse"></div>
                                                <div class="h-5 w-20 mx-2 bg-gray-200 rounded-md animate-pulse"></div>
                                            </div>
                                            <div class="flex justify-between w-full">
                                                <div class="flex gap-2">
                                                    <div class="flex gap-1">
                                                        @for ($j = 1; $j <= 5; $j++)
                                                            @if ($j <= 3)
                                                                <svg class="w-4 h-4 fill-gray-200 animate-pulse" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                                                    <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                                </svg>
                                                            @else
                                                                <svg class="w-4 h-4 fill-none stroke-gray-200 animate-pulse" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                                                    <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                                </svg>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <div class="h-4 w-8 bg-gray-200 rounded animate-pulse"></div>
                                                        <div class="h-4 w-12 bg-gray-200 rounded animate-pulse"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex justify-between items-center w-full">
                                                <div class="flex gap-2">
                                                    <div class="w-4 h-4 bg-gray-200 rounded-full animate-pulse"></div>
                                                    <div class="h-4 w-16 bg-gray-200 rounded animate-pulse"></div>
                                                </div>
                                            </div>
                                            <div class="flex justify-between items-center w-full">
                                                <div class="flex gap-2">
                                                    <div class="w-4 h-4 bg-gray-200 rounded-full animate-pulse"></div>
                                                    <div class="h-4 w-24 bg-gray-200 rounded animate-pulse"></div>
                                                </div>
                                            </div>
                                            <div class="flex justify-between items-center w-full">
                                                <div class="flex gap-2">
                                                    <div class="w-4 h-4 bg-gray-200 rounded-full animate-pulse"></div>
                                                    <div class="h-4 w-32 bg-gray-200 rounded animate-pulse"></div>
                                                </div>
                                            </div>
                                            <div class="flex justify-between items-center w-full">
                                                <div class="flex gap-4 w-full">
                                                    <div class="h-10 w-44 bg-gray-200 rounded-md animate-pulse"></div>
                                                    <div class="h-10 w-12 bg-gray-200 rounded-md animate-pulse"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                        <!-- Car List -->
                        <div id="car-list-content" class="grid grid-cols-1 md:grid-cols-12 gap-6 col-span-full">
                            @include('frontend.partials.car-list')
                        </div>
                    </div>
                    <div id="pagination" class="pagination flex justify-center text-sm mb-8">
                        @include('frontend.partials.pagination')
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script>
            $(document).ready(function () {
                const $filterForm = $('#filter-form');
                const $searchForm = $('#car-search');
                const $sortForm = $('#sort-form');
                const $carListContent = $('#car-list-content');
                const $carListSkeleton = $('#car-list-skeleton');
                const $pagination = $('#pagination');
                const $carsFound = $('#cars-found');
                const $clearFilters = $('#clear-filters');

                function showSkeleton() {
                    $carListSkeleton.removeClass('hidden');
                    $carListContent.addClass('hidden');
                }

                function hideSkeleton() {
                    $carListSkeleton.addClass('hidden');
                    $carListContent.removeClass('hidden');
                }

                function fetchCars(url = '{{ route('cars.index') }}') {
                    showSkeleton();
                    const formData = $filterForm.serialize() + '&' + $searchForm.serialize() + '&' + $sortForm.serialize();

                    console.log('Fetching cars with URL:', url, 'Data:', formData); // Debugging

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        dataType: 'json',
                        success: function (data) {
                            console.log('Fetch success:', data); // Debugging
                            $carListContent.html(data.cars);
                            $pagination.html(data.pagination);
                            $carsFound.html(data.cars_found);
                            hideSkeleton();
                            attachPaginationListeners();
                        },
                        error: function (xhr, status, error) {
                            console.error('AJAX Error:', status, error, xhr.responseText);
                            $carListContent.html('<p class="col-span-full text-center text-red-500 font-semibold py-8">Failed to load cars. Please try again or check the console for errors.</p>');
                            hideSkeleton();
                        }
                    });
                }

                function attachPaginationListeners() {
                    $pagination.find('.pagination-link').off('click').on('click', function (e) {
                        e.preventDefault();
                        const url = $(this).data('url');
                        console.log('Pagination clicked:', url); // Debugging
                        if (url) {
                            fetchCars(url);
                        }
                    });
                }

                $filterForm.on('submit', function (e) {
                    e.preventDefault();
                    console.log('Filter form submitted'); // Debugging
                    fetchCars();
                });

                $searchForm.on('submit', function (e) {
                    e.preventDefault();
                    console.log('Search form submitted'); // Debugging
                    fetchCars();
                });

                $sortForm.find('#sort').on('change', function () {
                    console.log('Sort changed:', $(this).val()); // Debugging
                    fetchCars();
                });

                $clearFilters.on('click', function (e) {
                    e.preventDefault();
                    console.log('Clear filters clicked'); // Debugging
                    $filterForm[0].reset();
                    $searchForm[0].reset();
                    $sortForm.find('#sort').val('');
                    fetchCars();
                });

                document.addEventListener('input-changed', () => {
                    console.log('Price range changed'); // Debugging
                    fetchCars();
                });

                // Initial fetch
                fetchCars();
                attachPaginationListeners();
            });
        </script>
    @endpush
</x-frontend-layout>
```