<x-frontend-layout>
    <section class="bg-[#f7f9fa]">
        <div class="container">
            <p>Browse through our verified professional drivers and find the right match for your journey.</p>
            <div class="py-10">
                <form action="" id="driver-search" class="flex justify-between items-center">
                    <label for="search"></label>
                    <div class="w-full bg-white px-2 py-1 rounded-lg border flex items-center">
                        <span><i class="fa-solid fa-magnifying-glass text-gray-400"></i></span>
                        <input type="text" id="search" name="search"
                            class="border-none focus:outline-none focus:ring-0 w-full"
                            placeholder="Search by location or name">
                    </div>
                    <button type="submit" class="text-white bg-primary px-5 rounded-lg h-[40px] mx-10">Search</button>
                </form>
            </div>

            <div class="grid grid-cols-12 gap-10">
                <div class="col-span-3">
                    <div class="bg-white rounded-xl border">
                        <div class="py-4 px-12 border-b">
                            <p class="text-2xl font-semibold">Filters</p>
                        </div>
                        <div class="p-8">
                            <form id="filter-form" method="POST">
                                @csrf
                                <div class="flex flex-col mb-4">
                                    <p class="font-semibold py-2 text-gray-700">Rating</p>
                                    @foreach ([5,4.5, 4, 3, 2, 1] as $rating)
                                    <label
                                        class="flex py-2 items-center hover:bg-gray-100 rounded-md transition cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $rating }}" class="hidden peer">
                                        <div
                                            class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 bg-white transition">
                                            <i class="fa-solid fa-check text-white text-xs"></i>
                                        </div>
                                        <div class="flex items-center justify-between w-full pl-3">
                                            <div class="flex items-center space-x-1">
                                                @for ($i = 0; $i < floor($rating); $i++) <svg
                                                    class="w-4 h-4 fill-[#F6A926]" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                    </svg>
                                                    @endfor
                                                    @if ($rating - floor($rating) >= 0.5)
                                                    <span class="relative">
                                                        <svg class="block fill-[#F6A926] absolute"
                                                            xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            fill="currentColor" viewBox="0 0 16 16"
                                                            style="clip-path: inset(0 50% 0 0);">
                                                            <path
                                                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                        </svg>
                                                        <svg class="block fill-none stroke-[#D1D5DB]"
                                                            xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 16 16">
                                                            <path
                                                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                        </svg>
                                                    </span>
                                                    @endif
                                            </div>
                                            <span class="text-sm text-gray-600">{{ $rating }} Star{{ $rating == 1 ? '' :
                                                's' }}</span>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>

                                <div class="flex flex-col mb-2">
                                    <p class="font-semibold py-2">Vehicle Type</p>
                                    @foreach ($v_types as $type)
                                    <label class="flex py-1 items-center">
                                        <input type="radio" name="v_type" value="{{ $type->id }}" class="hidden peer">
                                        <div
                                            class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 bg-white transition">
                                            <i class="fa-solid fa-check text-white"></i>
                                        </div>
                                        <div class="mx-4">
                                            <span class="mr-12">{{ $type->name }}</span>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>

                                <div class="flex flex-col mb-2">
                                    <p class="font-semibold py-2">Seating Capacity</p>
                                    <select name="seat" class="border border-gray-400 rounded-md p-2">
                                        <option value="">All Seats</option>
                                        @foreach (['2', '4', '5', '7', '8'] as $seat)
                                        <option value="{{ $seat }}">{{ $seat }} Seats</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="flex flex-col mb-2">
                                    <p class="font-semibold py-2">Fuel Type</p>
                                    <select name="fuel_type" class="border border-gray-400 rounded-md p-2">
                                        <option value="">All Fuel Types</option>
                                        @foreach (['Petrol', 'Diesel', 'Electric', 'Hybrid'] as $fuel)
                                        <option value="{{ $fuel }}">{{ $fuel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="flex flex-col mb-2">
                                    <p class="font-semibold py-2">Transmission</p>
                                    <select name="transmission" class="border border-gray-400 rounded-md p-2">
                                        <option value="">All Transmissions</option>
                                        @foreach (['Manual', 'Automatic'] as $trans)
                                        <option value="{{ $trans }}">{{ $trans }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="flex justify-between">
                                    <a href="{{ route('cars.index') }}" class="border px-4 py-2 rounded-md"
                                        id="clear-filters">Clear All</a>
                                    <button type="submit"
                                        class="px-4 py-2 text-white bg-primary rounded-md">Apply</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-span-9">
                    <div class="flex">
                        <div class="w-1/2 bg-white border px-4 py-2 rounded-md" id="cars-found">
                            {{ $cars_found }} {{ $cars_found === 1 ? 'car found' : 'cars found' }}.
                        </div>
                        <div class="flex items-center justify-between w-1/2">
                            <div class="flex items-center ml-5">
                                View:
                                <div class="bg-gray-200 p-1 rounded mx-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M5 11q-.402 0-.701-.299T4 10V5q0-.402.299-.701T5 4h5q.402 0 .701.299T11 5v5q0 .402-.299.701T10 11zm0 9q-.402 0-.701-.299T4 19v-5q0-.402.299-.701T5 13h5q.402 0 .701.299T11 14v5q0 .402-.299.701T10 20zm9-9q-.402 0-.701-.299T13 10V5q0-.402.299-.701T14 4h5q.402 0 .701.299T20 5v5q0 .402-.299.701T19 11zm0 9q-.402 0-.701-.299T13 19v-5q0-.402.299-.701T14 13h5q.402 0 .701.299T20 14v5q0 .402-.299.701T19 20zM5 10h5V5H5zm9 0h5V5h-5zm0 9h5v-5h-5zm-9 0h5v-5H5zm5-9"
                                            stroke-width="0.2" stroke="currentColor" />
                                    </svg>
                                </div>
                                <div class="bg-gray-200 p-1 rounded mx-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M5.616 10.635q-.691 0-1.153-.463T4 9.019V5.616q0-.691.463-1.153T5.616 4h12.769q.69 0 1.153.463T20 5.616v3.403q0 .69-.462 1.153t-1.153.463zm0-1h12.769q.269 0 .442-.173T19 9.019V5.616q0-.27-.173-.443T18.385 5H5.615q-.269 0-.442.173T5 5.616v3.403q0 .27.173.443t.443.173m0 10.365q-.691 0-1.153-.462T4 18.384V15q0-.69.463-1.153t1.153-.462h12.769q.69 0 1.153.462T20 15v3.385q0 .69-.462 1.152T18.384 20zm0-1h12.769q.269 0 .442-.173t.173-.442V15q0-.27-.173-.442q-.173-.173-.442-.173H5.615q-.269 0-.442.173T5 15v3.385q0 .269.173.442t.443.173M5 9.635V5zM5 19v-4.615z"
                                            stroke-width="0.2" stroke="currentColor" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <form id="sort-form" method="POST">
                                    @csrf
                                    <label for="sort">Sort by:</label>
                                    <select name="sort" id="sort"
                                        class="bg-primary text-white rounded font-light h-[40px]">
                                        <option value="" class="bg-white text-black">Recommended</option>
                                        <option value="asc" class="bg-white text-black">A to Z</option>
                                        <option value="desc" class="bg-white text-black">Z to A</option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div id="car-list" class="grid grid-cols-12 py-10 gap-6">
                        @include('frontend.partials.car-list')
                    </div>
                    <div id="pagination" class="pagination flex justify-center text-sm mb-8">
                        @include('frontend.partials.pagination')
                    </div>
                </div>
            </div>
    </section>
    @push('scripts')
    <script>
        $(document).ready(function () {
                    const $filterForm = $('#filter-form');
                    const $searchForm = $('#driver-search');
                    const $sortForm = $('#sort-form');
                    const $carList = $('#car-list');
                    const $pagination = $('#pagination');
                    const $carsFound = $('#cars-found');
                    const $clearFilters = $('#clear-filters');

                    function fetchCars(url = '{{ route('cars.index') }}') {
                        // Combine form data
                        const formData = $filterForm.serializeArray()
                            .concat($searchForm.serializeArray())
                            .concat($sortForm.serializeArray());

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
                                $carList.html(data.cars);
                                $pagination.html(data.pagination);
                                $carsFound.html(data.cars_found);
                                attachPaginationListeners();
                            },
                            error: function (xhr, status, error) {
                                console.error('Error:', error);
                                alert('An error occurred while fetching cars. Please try again.');
                            }
                        });
                    }

                    function attachPaginationListeners() {
                        $('.pagination-link').on('click', function (e) {
                            e.preventDefault();
                            const url = $(this).data('url');
                            // Append current form data to pagination URL
                            const formData = $filterForm.serializeArray()
                                .concat($searchForm.serializeArray())
                                .concat($sortForm.serializeArray());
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
                                    $carList.html(data.cars);
                                    $pagination.html(data.pagination);
                                    $carsFound.html(data.cars_found);
                                    attachPaginationListeners();
                                },
                                error: function (xhr, status, error) {
                                    console.error('Error:', error);
                                    alert('An error occurred while fetching cars. Please try again.');
                                }
                            });
                        });
                    }

                    $filterForm.on('submit', function (e) {
                        e.preventDefault();
                        fetchCars();
                    });

                    $searchForm.on('submit', function (e) {
                        e.preventDefault();
                        fetchCars();
                    });

                    $sortForm.find('#sort').on('change', function () {
                        fetchCars();
                    });

                    $clearFilters.on('click', function (e) {
                        e.preventDefault();
                        $filterForm[0].reset();
                        $searchForm[0].reset();
                        $sortForm.find('#sort').val('');
                        fetchCars();
                    });

                    attachPaginationListeners();
                });
    </script>
    @endpush
</x-frontend-layout>