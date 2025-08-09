<x-frontend-layout :meta_keywords="$meta_keywords" :meta_description="$meta_description">

    <section class="container mx-auto   py-8">

       
        <!-- Responsive Image Gallery -->

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            <!-- Main Image Container -->
            <div class="w-full aspect-[600/317] lg:aspect-auto rounded-lg shadow-md overflow-hidden">

                <img src="{{ asset(Storage::url($vehicle->pictures[0])) }}" alt="{{ $vehicle->name }}"
                    id="main-vehicle-image" class="w-full h-full object-cover">
            </div>

            <!-- Thumbnail Grid Container -->
            <div class="grid grid-cols-2 grid-rows-2 gap-4">

                @if(isset($vehicle->pictures[1]))
                <!-- Thumbnail 1 -->
                <div class="w-full aspect-[4/2] rounded-lg shadow-md overflow-hidden">

                    <img src="{{ asset(Storage::url($vehicle->pictures[1])) }}" alt="{{ '1'.$vehicle->name }}"
                        class="w-full h-full object-cover thumbnail-image cursor-pointer">
                </div>
                @endif

                @if(isset($vehicle->pictures[2]))
                <!-- Thumbnail 2 -->
                <div class="w-full aspect-[4/2] rounded-lg shadow-md overflow-hidden">
                    <img src="{{ asset(Storage::url($vehicle->pictures[2])) }}" alt="{{ '2'.$vehicle->name }}"
                        class="w-full h-full object-cover thumbnail-image cursor-pointer">
                </div>
                @endif

                @if(isset($vehicle->pictures[3]))
                <!-- Thumbnail 3 -->
                <div class="w-full aspect-[4/2] rounded-lg shadow-md overflow-hidden">
                    <img src="{{ asset(Storage::url($vehicle->pictures[3])) }}" alt="{{ '3'.$vehicle->name }}"
                        class="w-full h-full object-cover thumbnail-image cursor-pointer">
                </div>
                @endif

                @if(isset($vehicle->pictures[4]))
                <!-- Thumbnail 4 -->
                <div class="w-full aspect-[4/2] rounded-lg shadow-md overflow-hidden">
                    <img src="{{ asset(Storage::url($vehicle->pictures[4])) }}" alt="{{ '4'.$vehicle->name }}"
                        class="w-full h-full object-cover thumbnail-image cursor-pointer">
                </div>
                @endif

            </div>
        </div>

        <!-- Details and Form Section -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left Column: Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Vehicle Details -->
                <div>
                    @if($vehicle->status == "active")
                    <span
                        class="inline-block bg-[#0BBB2B] text-[12px] text-white font-semibold text-center px-[5px] py-[5px] rounded-[5px]">Available
                        To Book</span>
                    @else
                    <span
                        class="inline-block bg-[#bb0b20] text-[12px] text-white font-semibold text-center px-[5px] py-[5px] rounded-[5px]">Unavailable
                        For Booking</span>
                    @endif
                    <h1 class="text-[32px] font-semibold text-primary  mt-2">{{ $vehicle->name }}</h1>
                    <p class="text-sm text-[#8F8F8F] mt-1">{{ collect($vehicle->tags)->implode(' | ') }}
                    </p>

                    <div class="vehicle-description prose text-justify max-w-none text-gray-700 mt-4">
                        {!! $vehicle->description !!}
                    </div>
                </div>

                <!-- Vehicle Features -->
                <div class="text-[16px] text-[#000000] ">
                    <h2 class="font-semibold text-gray-800 mb-4">Vehicle Features:</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3  gap-4 text-gray-700">
                        @if($vehicle->suv)
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" width="24" height="24"
                                viewBox="0 0 24 24">
                                <g fill="none">
                                    <path
                                        d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                                    <path fill="currentColor"
                                        d="M15.764 4a3 3 0 0 1 2.683 1.658l1.383 2.765c.244-.1.487-.201.723-.318a1 1 0 0 1 .894 1.79c-.494.246-.72.322-.72.322l.956 1.913c.209.417.317.876.317 1.342V16a3 3 0 0 1-1 2.236V19.5a1.5 1.5 0 0 1-3 0V19H6v.5a1.5 1.5 0 0 1-3 0v-1.264c-.614-.55-1-1.348-1-2.236v-2.528a3 3 0 0 1 .317-1.341l.956-1.914a14 14 0 0 1-.718-.321a1 1 0 0 1-.45-1.343a1.01 1.01 0 0 1 1.347-.445q.354.17.718.315l1.383-2.765A3 3 0 0 1 8.236 4Zm3.07 6.904C17.134 11.441 14.715 12 12 12s-5.134-.56-6.834-1.096l-1.06 2.12a1 1 0 0 0-.106.448V16a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-2.528a1 1 0 0 0-.106-.447l-1.06-2.12ZM7.5 13a1.5 1.5 0 1 1 0 3a1.5 1.5 0 0 1 0-3m9 0a1.5 1.5 0 1 1 0 3a1.5 1.5 0 0 1 0-3m-.736-7H8.236a1 1 0 0 0-.894.553L6.072 9.09C7.62 9.555 9.706 10 12 10s4.38-.445 5.927-.91l-1.269-2.537A1 1 0 0 0 15.764 6" />
                                </g>
                            </svg>
                            <span>SUV</span>
                        </div>
                        @endif
                        @if($vehicle->transmission)
                        <div class="flex items-center flex-1 space-x-2 lg:mr-3 ">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" width="24" height="24"
                                viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M4 21q-1.25 0-2.125-.875T1 18q0-.975.563-1.75T3 15.175v-6.35q-.875-.3-1.437-1.075T1 6q0-1.25.875-2.125T4 3t2.125.875T7 6q0 .975-.562 1.75T5 8.825V11h6V8.825q-.875-.3-1.437-1.075T9 6q0-1.25.875-2.125T12 3t2.125.875T15 6q0 .975-.562 1.75T13 8.825V11h5q.425 0 .713-.287T19 10V8.825q-.875-.3-1.437-1.075T17 6q0-1.25.875-2.125T20 3t2.125.875T23 6q0 .975-.562 1.75T21 8.825V10q0 1.25-.875 2.125T18 13h-5v2.175q.875.3 1.438 1.075T15 18q0 1.25-.875 2.125T12 21t-2.125-.875T9 18q0-.975.563-1.75T11 15.175V13H5v2.175q.875.3 1.438 1.075T7 18q0 1.25-.875 2.125T4 21m0-2q.425 0 .713-.288T5 18t-.288-.712T4 17t-.712.288T3 18t.288.713T4 19M4 7q.425 0 .713-.288T5 6t-.288-.712T4 5t-.712.288T3 6t.288.713T4 7m8 12q.425 0 .713-.288T13 18t-.288-.712T12 17t-.712.288T11 18t.288.713T12 19m0-12q.425 0 .713-.288T13 6t-.288-.712T12 5t-.712.288T11 6t.288.713T12 7m8 0q.425 0 .713-.288T21 6t-.288-.712T20 5t-.712.288T19 6t.288.713T20 7m0-1" />
                            </svg>
                            <span>
                                {{ $vehicle->transmission=="Automatic"?"Auto":$vehicle->transmission }}
                                <span>Transmission</span>
                            </span>
                        </div>
                        @endif
                        @if($vehicle->ac)
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" width="16" height="16"
                                viewBox="0 0 16 16">
                                <path fill="currentColor" d="M13 4v8h-2V6H9v4H5v2H3V8h4V4z" />
                            </svg>
                            <span>Ac</span>
                        </div>
                        @endif
                        @if($vehicle->fuel_type)
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" width="24" height="24"
                                viewBox="0 0 24 24">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 22h12M4 9h10m0 13V4a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v18m10-9h2a2 2 0 0 1 2 2v2a2 2 0 0 0 2 2a2 2 0 0 0 2-2V9.83a2 2 0 0 0-.59-1.42L18 5" />
                            </svg>
                            <span>
                                {{ ucfirst($vehicle->fuel_type) }}
                            </span>
                        </div>
                        @endif
                        @if($vehicle->seat)
                        <div class="flex items-center space-x-2">
                            <svg class="h-6 w-6 text-primary" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M8.482 18h9.49c1.12 0 2.028-.892 2.028-1.993c0-1.507-2.028-1.993-2.028-1.993S14.284 12.596 10 14c0 0-.139-5.127-2.29-10.83c-.425-1.124-1.809-1.508-2.825-.843a1.94 1.94 0 0 0-.846 2.01l2.454 12.06A2.02 2.02 0 0 0 8.482 18m4.018-7.5H18M16 18l-3 4m0 0H8m5 0h5"
                                    color="currentColor" />
                            </svg>
                            <span>{{ $vehicle->seat }} Seaters</span>
                        </div>
                        @endif
                        @if($vehicle->bluetooth || $vehicle->usb)
                        <div class="flex items-center space-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" width="24" height="24"
                                viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
                                    <path
                                        d="M8 9v6m4-6v6m-4-3h5c.932 0 1.398 0 1.765-.152a2 2 0 0 0 1.083-1.083C16 10.398 16 9.932 16 9" />
                                    <path
                                        d="M7 3.338A9.95 9.95 0 0 1 12 2c5.523 0 10 4.477 10 10s-4.477 10-10 10S2 17.523 2 12c0-1.821.487-3.53 1.338-5" />
                                </g>
                            </svg>
                            @if($vehicle->bluetooth)
                            <span class="m-0 p-0">Bluetooth</span>
                            @endif
                            @if($vehicle->usb)
                            <span class="m-0 p-0">/ USB</span>
                            @endif

                        </div>
                        @endif
                        @if($vehicle->gps)
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-geo-alt-fill h-6 w-6 text-primary" viewBox="0 0 16 16">
                                <path
                                    d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                            </svg>
                            <span>GPS</span>
                        </div>
                        @endif

                        @if($vehicle->power_door_lock)
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" width="48" height="48"
                                viewBox="0 0 48 48">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="4">
                                    <path d="M30 25h12m-6-6l6 6l-6 6M21 6v20c0 6.74-6.165 13.567-12 16" />
                                    <path
                                        d="M42 14V9a3 3 0 0 0-3-3H9a3 3 0 0 0-3 3v30a3 3 0 0 0 3 3h30a3 3 0 0 0 3-3v-3.5" />
                                </g>
                            </svg>
                            <span>Power door lock</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Form -->
            <div class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <button type="button" id="call-modal-btn" 
                        class="flex items-center justify-center w-full bg-white border border-primary text-primary px-4 py-2 rounded-lg font-semibold hover:bg-blue-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path
                                d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.518.759a11.037 11.037 0 006.105 6.105l.759-1.518a1 1 0 011.06-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                        </svg>
                        Call Now
                    </button>
                    <button class="w-full bg-primary text-white px-4 py-2 rounded-lg font-semibold  transition">Reserve
                        Now</button>
                </div>

                <!-- Inquiry Form -->
                <!-- Success Alert -->
                @if(Session::has('success-session'))
                <div x-data="{ show: true }" x-show="show"
                    class="relative bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <span>{{ Session::get('success-session') }}</span>
                    <button @click="show = false"
                        class="absolute top-0 right-2 mt-2 ml-3 mb-2  mr-3 text-green-700 hover:text-green-900 text-lg font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-x-lg" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                        </svg>
                    </button>
                </div>
                @endif

                <!-- Error Alert -->
                @if(Session::has('error-session'))
                <div x-data="{ show: true }" x-show="show"
                    class="relative bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <span>{{ Session::get('error-session') }}</span>
                    <button @click="show = false"
                        class="absolute top-0 -right-2 mt-2 mb-2  ml-3 mr-3 text-red-700 hover:text-red-900 text-lg font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-x-lg" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                        </svg>
                    </button>
                </div>
                @endif

                <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-primary text-white text-center py-4">
                        <h2 class="text-xl font-bold">Vehicle Booking Form</h2>

                    </div>



                    <form id="vehicle-booking-form" method="POST" action="{{ route('vehicle-booking.store') }}"
                        class="p-6 space-y-4 text-gray-700">
                        @csrf

                        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                        <input type="hidden" name="passenger_id"
                            value="{{ isset($passenger) && $passenger ? $passenger->id : '' }}">
                        <input type="hidden" name="car_owner_id" value="{{ $vehicle->carOwner->id }}">
                        <input type="hidden" name="vehicle_type_id" value="{{ $vehicle->vehicleType->id  }}">
                        <div>
                            <label for="full-name" class="text-sm font-medium text-gray-700">Full Name <span
                                    class="text-red-500">*</span> </label>
                            <input type="text" name="name" placeholder="Full Name" value="{{ old('name', Auth::user()->name ?? '') }}"
                                id="full-name"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary">
                            @error('name')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="passengers" class="text-sm font-medium text-gray-700">No. of
                                    Passenger <span class="text-red-500">*</span> </label>
                                <input type="number" id="passengers" placeholder="No. of Passengers" value="{{ old('passengers') }}" name="passengers"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary">
                                @error('passengers')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror

                            </div>
                            <div>
                                <label for="luggages" class="text-sm font-medium text-gray-700">No. of luggages <span
                                        class="text-red-500">*</span> </label>
                                <input type="number" placeholder="No. of Luggages" id="luggages" value="{{ old('luggages') }}" name="luggages"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary">
                                @error('luggages')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror

                            </div>
                        </div>

<!-- Modal backdrop -->
 <div id="modal-container" class="fixed h-screen  inset-0 bg-gray-300 bg-opacity-50 flex  items-center justify-center hidden z-[999999]">
        
        <!-- Modal Content -->
        <!-- The `relative` class is important for positioning the close button -->
        <div id="modal-content" class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-md relative">
            
            <!-- Close Button -->
            <button type="button" id="close-modal-btn" class="absolute top-0 right-0 mt-4 mr-4 text-gray-400 hover:text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Modal Header -->
            <h2 class="text-2xl font-bold mb-4">Contact Information</h2>
            
            <!-- Modal Body -->
            <p class="mb-6 text-gray-700">We're happy to help! Reach out to us via phone or email.</p>
            
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <span class="text-blue-500">📞</span>
                    <span class="font-semibold pr-1">Phone: </span>
                    <span class="ml-2 "> {{ $admin->phone ?? '9999999999' }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-blue-500">📧</span>
                    <span class="font-semibold pr-1">Email: </span>
                    <span class="ml-2 "> {{ $admin->email ?? 'jSv0i@example.com' }}</span>
                </div>
            </div>
        </div>
    </div>




                        <div>
                            <label for="date-picker" class="text-sm font-medium text-gray-700 ">Select Date <span
                                    class="text-red-500">*</span> </label>


                            <div x-data="{ bookedDates: {{ json_encode($bookedDates) }} }" x-init="
            flatpickr($refs.dateInput, { 
                altInput: true, 
                altFormat: 'F j, Y',
                dateFormat: 'Y-m-d',
                minDate: 'today',
                
                // THIS IS THE KEY PART: The 'disable' option
                // It takes an array of dates or a function. We will pass our array.
                disable: bookedDates 
            })
        " class="relative">
                                <input name="date" x-ref="dateInput" id="date-picker"
                                    value="{{ old('date', date('Y-m-d')) }}" type="text" placeholder="Select a date"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary cursor-pointer">
                                @error('date')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror

                                <div
                                    class="absolute inset-y-0 right-0 top-1 flex items-center px-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <!-- ===== END OF DATEPICKER FIELD ===== -->

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="from" class="text-sm font-medium text-gray-700">From <span
                                        class="text-red-500">*</span> </label>
                                <input type="text" name="from" placeholder="Source" value="{{ old('from') }}" id="from"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary">
                                @error('from')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="to" class="text-sm font-medium text-gray-700">To <span
                                        class="text-red-500">*</span> </label>
                                <input type="text" name="to" placeholder="Destination" value="{{ old('to') }}" id="to"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary">
                                @error('to')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="departure-time" class="text-sm font-medium text-gray-700">Departure time <span
                                    class="text-red-500">*</span> </label>
                            <input type="text" placeholder="HH:MM AM/PM" id="flatpickr-time" name="departure_time"
                                value="{{ old('departure_time') }}" id="departure-time"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary">
                            @error('departure_time')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="text-sm font-medium text-gray-700">Notes</label>
                            <textarea id="notes" name="notes" placeholder="Additional Notes" rows="4"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary">{{ old('notes') }}</textarea>
                            @error('notes')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>

                            @enderror
                        </div>


                        <button type="submit"
                            class="w-full bg-primary text-white py-3 px-4 rounded-lg font-semibold hover:bg-primary transition">Submit
                            Book now</button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Recent Reviews Section -->
        <section class="py-16 px-10 relative">
            <h2 class="text-3xl font-bold text-center text-gray-800">Recent <span class="text-primary">Reviews</span>
            </h2>
            <div class="relative review-slider mt-8">
                <!-- Review Card 1 -->
                @forelse($vehicle_reviews as $key => $review)
                <div class="px-2 py-4">
                    <div class="bg-white rounded-lg shadow-md p-6 text-center border border-gray-100">
                        <div class="inline-block p-1 bg-blue-200 rounded-full mb-4">
                            <img class="h-16 w-16 rounded-full object-cover"
                                src="{{ $review->passenger->user->profile_picture ? Storage::url($review->passenger->user->profile_picture) : 'https://i.pravatar.cc/80?u=' . $review->passenger->id }}"
                                alt="{{ $review->passenger->name }}">
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $review->passenger->name }}</h3>
                        <div class="flex justify-center my-2">
                            <span class="text-yellow-400 text-lg">
                                @php
                                $fullStars = floor($review->rating); // Integer part (e.g., 4 for 4.5)
                                $hasHalfStar = $review->rating - $fullStars >= 0.5; // True if decimal >= 0.5
                                @endphp
                                @for ($i = 1; $i <= 5; $i++) @if ($i <=$fullStars) ★ @elseif ($hasHalfStar &&
                                    $i==$fullStars + 1) ⯪ @else ☆ @endif @endfor </span>
                        </div>
                        <p class="text-gray-600 text-sm">
                            "{{ $review->message }}"
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-center text-gray-500 text-lg">No reviews yet for this driver.</p>
                @endforelse




            </div>
        </section>
    </section>
    @push('scripts')



    <script src="{{ asset('assets/js/custom/vehicle-details.js') }}"></script>

    <script>
        window.addEventListener('load', function () {
    // Time
    flatpickr('#flatpickr-time', {
      enableTime: true,
      noCalendar: true,
    altInput: true, 
    altFormat: "h:i K", 
    dateFormat: "H:i:S",
     
    })
  })
    </script>
    <script>
       $(document).ready(function() {

            // --- Function to show the modal ---
            // As requested, this function can be called to show the modal
            function callModal() {
                 $('body').addClass('overflow-hidden');
                $('#modal-container').removeClass('hidden');
            }

            // --- Function to hide the modal ---
            function closeModal() {
                 $('body').addClass('overflow-hidden');
                $('#modal-container').addClass('hidden');
            }

            // --- Event Handlers ---

            // Show modal when "Call Us Now" button is clicked
            $('#call-modal-btn').on('click', function() {
                callModal();
            });

            // Hide modal when the close button (X) is clicked
            $('#close-modal-btn').on('click', function() {
                closeModal();
            });

            // Hide modal when clicking on the transparent background
            $('#modal-container').on('click', function(event) {
                // Check if the clicked element is the container itself, not its content
                if ($(event.target).is('#modal-container')) {
                    closeModal();
                }
            });

            // Hide modal when the 'Escape' key is pressed
            $(document).on('keydown', function(event) {
                if (event.key === "Escape") {
                    closeModal();
                }
            });
        });

    </script>
    @endpush




</x-frontend-layout>