
<x-frontend-layout>
    <section class="bg-gray-100 min-h-screen py-10">
        <div class="container mx-auto px-4">
            <p class="text-lg text-gray-700 mb-6">Browse through our verified professional drivers and find the right match for your journey.</p>
            <div class="py-6">
                <form id="driver-search" class="flex flex-col md:flex-row justify-between items-center gap-4">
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
                                <!-- Experience -->
                                <div class="flex flex-col mb-6">
                                    <p class="font-semibold py-2 text-gray-700">Experience</p>
                                    @foreach (['5' => '5+ Years', '3' => '3-5 Years', '1' => '1+ Years', '-1' => 'Less than 1 Year'] as $value => $label)
                                        <label class="flex py-2 items-center hover:bg-gray-100 rounded-md transition cursor-pointer">
                                            <input type="radio" name="experience" value="{{ $value }}" class="hidden peer">
                                            <div class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-[var(--primary)] peer-checked:bg-[var(--primary)] bg-white transition">
                                                <i class="fa-solid fa-check text-white text-xs"></i>
                                            </div>
                                            <div class="pl-3">
                                                <span class="text-sm text-gray-600">{{ $label }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                <!-- Rating -->
                                <div class="flex flex-col mb-6">
                                    <p class="font-semibold py-2 text-gray-700">Rating</p>
                                    @foreach ([5, 4, 3, 2, 1] as $rating)
                                        <label class="flex py-2 items-center hover:bg-gray-100 rounded-md transition cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $rating }}" class="hidden peer">
                                            <div class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-[var(--primary)] peer-checked:bg-[var(--primary)] bg-white transition">
                                                <i class="fa-solid fa-check text-white text-xs"></i>
                                            </div>
                                            <div class="flex items-center justify-between w-full pl-3">
                                                <div class="flex items-center space-x-1">
                                                    @for ($i = 0; $i < $rating; $i++)
                                                        <svg class="w-4 h-4 fill-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                        </svg>
                                                    @endfor
                                                    @for ($i = $rating; $i < 5; $i++)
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
                                                <div class="bg-[var(--primary)] text-white text-xs px-2 py-1 rounded-md shadow">
                                                    Rs <span x-text="price"></span>
                                                </div>
                                                <div class="w-2 h-2 bg-[var(--primary)] rotate-45 mx-auto -mt-1"></div>
                                            </div>
                                        </template>
                                        <input type="range" 
                                               :min="min" 
                                               :max="max" 
                                               x-model="price"
                                               @input.debounce.300ms="$dispatch('input-changed')"
                                               @mouseenter="showTooltip = true"
                                               @mouseleave="showTooltip = false"
                                               class="w-full h-1 bg-[var(--secondary)] rounded-lg appearance-none cursor-pointer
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

                                <!-- Language -->
                                <div class="flex flex-col mb-6">
                                    <p class="font-semibold py-2 text-gray-700">Language</p>
                                    @foreach (['English', 'Hindi','Nepali'] as $lang)
                                        <label class="flex py-2 items-center hover:bg-gray-100 rounded-md transition cursor-pointer">
                                            <input type="radio" name="language" value="{{ $lang }}" class="hidden peer">
                                            <div class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-[var(--primary)] peer-checked:bg-[var(--primary)] bg-white transition">
                                                <i class="fa-solid fa-check text-white text-xs"></i>
                                            </div>
                                            <div class="pl-3">
                                                <span class="text-sm text-gray-600">{{ $lang }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                <!-- Status -->
                                {{-- <div class="flex flex-col mb-6">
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
                                </div> --}}

                                <!-- Buttons -->
                                <div class="flex justify-between mt-4">
                                    <button type="button" class="border border-gray-400 px-4 py-2 rounded-md text-sm text-gray-600 hover:bg-gray-100 transition" id="clear-filters">Clear All</button>
                                    <button type="submit" class="px-4 py-2 text-white bg-primary rounded-md text-sm hover:bg-primary transition">Apply</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Driver List -->
                <div class="col-span-1 md:col-span-9">
                    <div class="flex flex-col md:flex-row items-center justify-between mb-6">
                        <div class="w-full md:w-1/2 bg-white border px-4 py-2 rounded-md text-sm text-gray-600" id="drivers-found">
                            {{ $drivers_found }}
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
                                    <select name="sort" id="sort" class="bg-primary text-white rounded-md p-2 text-sm h-10 focus:ring-2 focus:ring-primary focus:border-primary">
                                        <option value="" class="bg-white text-black">Recommended</option>
                                        <option value="asc" class="bg-white text-black">A to Z</option>
                                        <option value="desc" class="bg-white text-black">Z to A</option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div id="driver-list" class="grid grid-cols-1 md:grid-cols-12 gap-6 py-6">
                        <!-- Skeleton Loader -->
                      @include('frontend.partials.driver-list-skeleton')
                        <!-- Driver List -->
                        <div id="driver-list-content" class="grid grid-cols-1 md:grid-cols-12 gap-6 col-span-full">
                            @include('frontend.partials.driver-list')
                        </div>
                    </div>
                    <div id="pagination" class="pagination flex justify-center text-sm mb-8">
                        @include('frontend.partials.driver-pagination')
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
                const $searchForm = $('#driver-search');
                const $sortForm = $('#sort-form');
                const $driverListContent = $('#driver-list-content');
                const $driverListSkeleton = $('#driver-list-skeleton');
                const $pagination = $('#pagination');
                const $driversFound = $('#drivers-found');
                const $clearFilters = $('#clear-filters');

                function showSkeleton() {
                    $driverListSkeleton.removeClass('hidden');
                    $driverListContent.addClass('hidden');
                }

                function hideSkeleton() {
                    $driverListSkeleton.addClass('hidden');
                    $driverListContent.removeClass('hidden');
                }

                function fetchDrivers(url = '{{ route('drivers.index') }}') {
                    showSkeleton();
                    const formData = $filterForm.serialize() + '&' + $searchForm.serialize() + '&' + $sortForm.serialize();

                    console.log('Fetching drivers with URL:', url, 'Data:', formData); // Debugging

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
                            $driverListContent.html(data.drivers);
                            $pagination.html(data.pagination);
                            $driversFound.html(data.drivers_found);
                            hideSkeleton();
                            attachPaginationListeners();
                        },
                        error: function (xhr, status, error) {
                            console.error('AJAX Error:', status, error, xhr.responseText);
                            $driverListContent.html('<p class="col-span-full text-center text-red-500 font-semibold py-8">Failed to load drivers. Please try again or check the console for errors.</p>');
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
                            fetchDrivers(url);
                        }
                    });
                }

                $filterForm.on('submit', function (e) {
                    e.preventDefault();
                    console.log('Filter form submitted'); // Debugging
                    fetchDrivers();
                });

                $searchForm.on('submit', function (e) {
                    e.preventDefault();
                    console.log('Search form submitted'); // Debugging
                    fetchDrivers();
                });

                $sortForm.find('#sort').on('change', function () {
                    console.log('Sort changed:', $(this).val()); // Debugging
                    fetchDrivers();
                });

                $clearFilters.on('click', function (e) {
                    e.preventDefault();
                    console.log('Clear filters clicked'); // Debugging
                    $filterForm[0].reset();
                    $searchForm[0].reset();
                    $sortForm.find('#sort').val('');
                    fetchDrivers();
                });

                document.addEventListener('input-changed', () => {
                    console.log('Price range changed'); // Debugging
                    fetchDrivers();
                });
                  fetchDrivers();
                // Initial fetch not needed since server renders initial list
                attachPaginationListeners();
                 
            });
        </script>
    @endpush
</x-frontend-layout>
```