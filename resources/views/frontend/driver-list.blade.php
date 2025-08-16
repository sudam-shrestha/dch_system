<x-frontend-layout>
    <section class="bg-[#f7f9fa]">
        <div class="container">
            <p>
                Browse through our varified professional driver and find the right match by your journey.
            </p>
            <div class="py-10">
                <form action="" id="driver-search" class="flex justify-between items-center">
                    <label for="search"></label>
                    <div class="w-full bg-white px-2 py-1 rounded-lg border flex items-center">

                        <span> <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                        </span> <input type="text" id="search" name="search"
                            class="border-none focus:outline-none focus:ring-0 w-full"
                            placeholder="Search by location or experiences">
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
                            <form action="{{route('drivers.filter')}}" method="GET">
                                @csrf
                                {{-- Experience --}}
                                <div class="flex flex-col mb-2">
                                    <p class="font-semibold py-2">Experience</p>
                                    <label class="flex py-1">
                                        <input type="radio" name="experience" value="5" id="5plus"
                                            class="hidden peer">
                                        <div
                                            class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 bg-white transition">
                                            <i class="fa-solid fa-check text-white"></i>
                                        </div>
                                        <p class="px-3">5+ Years</p>
                                    </label>
                                    <label class="flex py-1">
                                        <input type="radio" name="experience" class="hidden peer" value="3"
                                            id="3to5">
                                        <div
                                            class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 bg-white transition">
                                            <i class="fa-solid fa-check text-white"></i>
                                        </div>
                                        <p class="px-3">3-5 Years</p>
                                    </label>
                                    <label class="flex py-1">
                                        <input type="radio" name="experience" class="hidden peer" value="1"
                                            id="1plus">
                                        <div
                                            class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 bg-white transition">
                                            <i class="fa-solid fa-check text-white"></i>
                                        </div>
                                        <p class="px-3">1+ Years</p>
                                    </label>
                                    <label class="flex py-1">
                                        <input type="radio" name="experience" class="hidden peer" value="-1"
                                            id="1minus">
                                        <div
                                            class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 bg-white transition">
                                            <i class="fa-solid fa-check text-white"></i>
                                        </div>
                                        <p class="px-3">Less than 1 Year</p>
                                    </label>
                                </div>

                                {{-- Rating --}}
                                <div class="flex flex-col mb-2">
                                    <p class="font-semibold py-2">Rating</p>
                                    <label class="flex py-1 items-center">
                                        <input type="radio" name="rating" value="5" id="5plus"
                                            class="hidden peer">
                                        <div
                                            class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 bg-white transition">
                                            <i class="fa-solid fa-check text-white"></i>
                                        </div>
                                        <div class="px-3 flex items-center justify-between w-full">
                                            <div class="flex">
                                                @for ($i = 0; $i < 5; $i++)
                                                    <svg class="block fill-[#F6A926]" xmlns="http://www.w3.org/2000/svg"
                                                        width="16" height="16" fill="currentColor"
                                                        class="bi bi-star-fill" viewBox="0 0 16 16">
                                                        <path
                                                            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                    </svg>
                                                @endfor
                                            </div>
                                            <span class="mr-12">5 star</span>
                                        </div>
                                    </label>
                                    <label class="flex py-1 items-center">
                                        <input type="radio" name="rating" value="4" id="5plus"
                                            class="hidden peer">
                                        <div
                                            class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 bg-white transition">
                                            <i class="fa-solid fa-check text-white"></i>
                                        </div>
                                        <div class="px-3 flex items-center justify-between w-full">
                                            <div class="flex">
                                                @for ($i = 0; $i < 4; $i++)
                                                    <svg class="block fill-[#F6A926]" xmlns="http://www.w3.org/2000/svg"
                                                        width="16" height="16" fill="currentColor"
                                                        class="bi bi-star-fill" viewBox="0 0 16 16">
                                                        <path
                                                            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                    </svg>
                                                @endfor
                                            </div>
                                            <span class="mr-12">4 star</span>
                                        </div>
                                    </label>
                                    <label class="flex py-1 items-center">
                                        <input type="radio" name="rating" value="3" id="5plus"
                                            class="hidden peer">
                                        <div
                                            class="flex justify-center items-center w-5 h-5 rounded border border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 bg-white transition">
                                            <i class="fa-solid fa-check text-white"></i>
                                        </div>
                                        <div class="px-3 flex items-center justify-between w-full">
                                            <div class="flex">
                                                @for ($i = 0; $i < 3; $i++)
                                                    <svg class="block fill-[#F6A926]"
                                                        xmlns="http://www.w3.org/2000/svg" width="16"
                                                        height="16" fill="currentColor" class="bi bi-star-fill"
                                                        viewBox="0 0 16 16">
                                                        <path
                                                            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                                    </svg>
                                                @endfor
                                            </div>
                                            <span class="mr-12">3 star</span>
                                        </div>
                                    </label>


                                </div>

                                {{-- price range --}}
                                <div class="flex flex-col mb-2" x-data="{ price: 800 }">
                                    <p class="font-semibold py-2">Price Range</p>
                                    <input type="range" name="" id="" min="500"
                                        max="1000" x-model = "price" {{-- by chat gpt --}}
                                        class="w-full mt-5 mb-8 h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer
                                            [&::-webkit-slider-thumb]:appearance-none
                                            [&::-webkit-slider-thumb]:w-4
                                            [&::-webkit-slider-thumb]:h-4
                                            [&::-webkit-slider-thumb]:bg-blue-500
                                            [&::-webkit-slider-thumb]:rounded-full
                                            [&::-webkit-slider-thumb]:shadow-md
                                            [&::-moz-range-thumb]:bg-blue-500
                                            [&::-moz-range-thumb]:rounded-full
                                            [&::-moz-range-thumb]:w-4
                                            [&::-moz-range-thumb]:h-4
                                                                        ">
                                    <div class="flex justify-between items-center">
                                        <span>
                                            Rs 500
                                        </span>
                                        <span>
                                            Rs 1000
                                        </span>
                                    </div>
                                </div>

                                {{-- Vehicle Type --}}
                                <div class="flex flex-col mb-2">
                                    <p class="font-semibold py-2">Vehicle Type</p>
                                    @foreach ($v_types as $type)    
                                        <label class="flex py-1 items-center">
                                            <input type="radio" name="v_type" value="{{ $type->id }}"
                                                class="hidden peer">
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
                                <div class="flex justify-between    ">
                                    <a href="{{ route('drivers.index') }}" class="border px-4 py-2 rounded-md">Clear
                                        All</a>
                                    <button type="submit"
                                        class="px-4 py-2 text-white bg-primary rounded-md">Apply</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                {{-- actions --}}
                <div class="col-span-9">
                    <div class="flex">
                        <div class="w-1/2 bg-white border px-4 py-2 rounded-md">
                          {{$drivers_found}} Driver found
                        </div>
                        <div class="flex items-center justify-between w-1/2 ">
                            <div class="flex items-center ml-5">
                                View:
                                <div class="bg-gray-200 p-1 rounded mx-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M5 11q-.402 0-.701-.299T4 10V5q0-.402.299-.701T5 4h5q.402 0 .701.299T11 5v5q0 .402-.299.701T10 11zm0 9q-.402 0-.701-.299T4 19v-5q0-.402.299-.701T5 13h5q.402 0 .701.299T11 14v5q0 .402-.299.701T10 20zm9-9q-.402 0-.701-.299T13 10V5q0-.402.299-.701T14 4h5q.402 0 .701.299T20 5v5q0 .402-.299.701T19 11zm0 9q-.402 0-.701-.299T13 19v-5q0-.402.299-.701T14 13h5q.402 0 .701.299T20 14v5q0 .402-.299.701T19 20zM5 10h5V5H5zm9 0h5V5h-5zm0 9h5v-5h-5zm-9 0h5v-5H5zm5-9"
                                            stroke-width="0.2" stroke="currentColor" />
                                    </svg>
                                </div>
                                <div class="bg-gray-200 p-1 rounded mx-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M5.616 10.635q-.691 0-1.153-.463T4 9.019V5.616q0-.691.463-1.153T5.616 4h12.769q.69 0 1.153.463T20 5.616v3.403q0 .69-.462 1.153t-1.153.463zm0-1h12.769q.269 0 .442-.173T19 9.019V5.616q0-.27-.173-.443T18.385 5H5.615q-.269 0-.442.173T5 5.616v3.403q0 .27.173.443t.443.173m0 10.365q-.691 0-1.153-.462T4 18.384V15q0-.69.463-1.153t1.153-.462h12.769q.69 0 1.153.462T20 15v3.385q0 .69-.462 1.152T18.384 20zm0-1h12.769q.269 0 .442-.173t.173-.442V15q0-.27-.173-.442q-.173-.173-.442-.173H5.615q-.269 0-.442.173T5 15v3.385q0 .269.173.442t.443.173M5 9.635V5zM5 19v-4.615z"
                                            stroke-width="0.2" stroke="currentColor" />
                                    </svg>
                                </div>
                            </div>

                            <div class="">
                               <form action="{{route('drivers.sort')}}" method="GET">
                                 Sort by: <select name="sort" id="" onchange="this.form.submit()"
                                    class="bg-primary text-white rounded font-light h-[40px]">
                                    <option value="" class="bg-white text-black">Recommeded</option>
                                    <option value="asc" class="bg-white text-black">a to z</option>
                                    <option value="desc" class="bg-white text-black">z to a</option>
                                </select>
                               </form>
                            </div>
                        </div>
                        <div>
                        </div>
                    </div>

                    {{-- driver lists --}}
                    <div class="grid grid-cols-12 py-10 gap-6">
                        @if ($drivers->count() === 0)
                         <div class="text-primary text-2xl text-center col-span-full">
                                No related Drivers Found !!
                            </div>
                            {{-- {{dd($drivers)}} --}}
                            @else
                            @forelse($drivers as $key => $driver)
                                <div class="col-span-4 p">
                                    <x-cards.driver-card :driver="$driver" />
                                </div>
                            @endforeach
                           
                        @endif

                    </div>
                    <div class="pagination flex justify-center text-sm mb-8">
                        @if ($drivers->onFirstPage())
                            <span class="px-3 py-1"><i class="fa-solid fa-angle-left"></i></i></span>
                        @else
                            <a href="{{ $drivers->previousPageUrl() }}" class="px-3 py-1"><i
                                    class="fa-solid fa-angle-left"></i></i></a>
                        @endif

                        @for ($i = 1; $i <= $drivers->lastPage(); $i++)
                            @if ($i == $drivers->currentPage())
                                <span
                                    class="current px-3 py-1 bg-primary text-white rounded-full">{{ $i }}</span>
                            @else
                                <a href="{{ $drivers->url($i) }}" class="px-3 py-1">{{ $i }}</a>
                            @endif
                        @endfor

                        @if ($drivers->hasMorePages())
                            <a href="{{ $drivers->nextPageUrl() }}" class="px-3 py-1"><i
                                    class="fa-solid fa-angle-right"></i></a>
                        @else
                        @endif
                    </div>


                </div>



            </div>
    </section>
</x-frontend-layout>
