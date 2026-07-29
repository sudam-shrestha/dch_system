<x-frontend-layout :meta_keywords="$meta_keywords ?? 'driver details, book driver'" :meta_description="$meta_description ?? 'Details for ' . $driver->name">

    <section class="container mx-auto py-8 px-2">

        <!-- Main Driver Info and Booking Form Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left Column: Driver Profile Details -->

            <!-- START: REPLACEMENT FOR DRIVER PROFILE CARD -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow-md overflow-hidden">

                <!-- Image Banner -->
                <div>
                    <img src="{{ $driver->profile_picture ? asset(Storage::url($driver->profile_picture)) : 'https://via.placeholder.com/1200x600.png/EBF4FF/7F9CF5?text=Driver' }}"
                        alt="{{ $driver->name }}"
                        class="w-full object-cover 
                    aspect-[16/9]
                    sm:aspect-[2/1]">
                </div>

                <!-- Content Area -->


                <div class="p-4 sm:p-6">

                    <!-- Section 1: Header -->
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <!-- Name & Verification -->
                        <div class="flex items-center gap-3">
                            <h1 class="text-3xl font-bold text-gray-800">{{ $driver->name }}</h1>
                            <span class="text-primary" title="Verified Driver">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745-.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a.75.75 0 00-1.06-1.06L9 10.94l-1.72-1.72a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.06 0l4.25-4.25z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                        <!-- Status & Member Since -->
                        <div class="flex flex-col items-end gap-1 text-sm">
                            <span
                                class="py-1 px-3 rounded-full font-semibold {{ $driver->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $driver->status == 'active' ? 'Available' : 'Unavailable' }}
                            </span>

                        </div>
                    </div>

                    <!-- Section 2: Trust Signals -->
                    <div
                        class="mt-4 flex flex-wrap items-center justify-between   text-sm text-gray-600 border-b border-gray-200 pb-5">
                        <div class="flex items-center gap-x-6 gap-y-2">
                            <div class="flex items-center gap-1.5">
                                <div class="flex items-center">
                                    @php
                                        $fullStars = floor($driver->rating);
                                        $hasHalfStar = $driver->rating - $fullStars >= 0.5;
                                    @endphp
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $fullStars)
                                            <!-- Full Star -->
                                            <svg class="w-5 h-5 text-yellow-500" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        @elseif ($hasHalfStar && $i == $fullStars + 1)
                                            <!-- Half Star -->
                                            <span class="relative">
                                                <svg class="w-5 h-5 text-yellow-500 absolute" fill="currentColor"
                                                    viewBox="0 0 20 20" style="clip-path: inset(0 50% 0 0);">
                                                    <path
                                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                </svg>
                                                <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                </svg>
                                            </span>
                                        @else
                                            <!-- Empty Star -->
                                            <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        @endif
                                    @endfor
                                </div>
                                <span
                                    class="font-bold text-base text-gray-700">{{ number_format($driver->rating, 1) }}</span>
                                <span class="text-gray-500">Rating</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span
                                    class="font-semibold text-base text-gray-700">{{ $driver->driver_bookings->where('status', 'completed')->count() }}</span>
                                <span class="text-gray-500">Trips Completed</span>
                            </div>
                        </div>
                        <div>
                            <p class="text-gray-500">Member since <span
                                    class="font-medium text-gray-700">{{ $driver->created_at->format('M, Y') }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Section 3: Unified Details Grid -->
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-x-3 gap-y-6">
                        @if ($driver->email)
                            <div class="flex items-start gap-3 ">
                                <span class="mt-0.5 text-primary"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg></span>
                                <div>
                                    <p class="text-sm text-gray-500">Email</p><a href="mailto:{{ $driver->email }}"
                                        class="font-semibold text-gray-800 hover:text-primary transition">{{ $driver->email }}</a>
                                </div>
                            </div>
                        @endif


                        @if ($driver->phone)
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 text-primary"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg></span>
                                <div>
                                    <p class="text-sm text-gray-500">Phone</p>
                                    <p class="font-semibold text-gray-800">{{ $driver->phone }}</p>
                                </div>
                            </div>
                        @endif
                        @if ($driver->experience)
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 text-primary"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg></span>
                                <div>
                                    <p class="text-sm text-gray-500">Experience</p>
                                    <p class="font-semibold text-gray-800">{{ $driver->experience }} Years</p>
                                </div>
                            </div>
                        @endif

                        @if ($driver->age)
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 text-primary"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg></span>
                                <div>
                                    <p class="text-sm text-gray-500">Age</p>
                                    <p class="font-semibold text-gray-800">{{ $driver->age }} years</p>
                                </div>
                            </div>
                        @endif


                        @if ($driver->address)
                            <div class="flex items-start gap-3 sm:col-span-2">
                                <span class="mt-0.5 text-primary"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg></span>
                                <div>
                                    <p class="text-sm text-gray-500">Address</p>
                                    <p class="font-semibold text-gray-800">{{ $driver->address }}</p>
                                </div>
                            </div>
                        @endif



                        @if ($driver->language && count((array) $driver->language) > 0)
                            <div class="flex items-start gap-3 sm:col-span-2">
                                <span class="mt-0.5 text-primary"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9V3m0 18a9 9 0 009-9m-9 9a9 9 0 00-9-9" />
                                    </svg></span>
                                <div>
                                    <p class="text-sm text-gray-500">Languages</p>
                                    <p class="font-semibold text-gray-800">
                                        {{ implode(', ', (array) $driver->language) }}
                                    </p>
                                </div>
                            </div>
                        @endif





                    </div>
                </div>
            </div>
            <!-- END: REPLACEMENT FOR DRIVER PROFILE CARD -->


            <!-- Right Column: Booking Form -->
            <div class="lg:col-span-1 sticky top-8">
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden sticky top-8">
                    <!-- Success Alert -->
                    @if (Session::has('success-session'))
                        <div x-data="{ show: true }" x-show="show"
                            class="relative bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <span>{{ Session::get('success-session') }}</span>
                            <button @click="show = false"
                                class="absolute top-0 right-2 mt-2 ml-3 mb-2  mr-3 text-green-700 hover:text-green-900 text-lg font-bold">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                    <path
                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    <!-- Error Alert -->
                    @if (Session::has('error-session'))
                        <div x-data="{ show: true }" x-show="show"
                            class="relative bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <span>{{ Session::get('error-session') }}</span>
                            <button @click="show = false"
                                class="absolute top-0 -right-2 mt-2 mb-2  ml-3 mr-3 text-red-700 hover:text-red-900 text-lg font-bold">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                    <path
                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                                </svg>
                            </button>
                        </div>
                    @endif
                    <div class="bg-primary text-white text-center py-4">
                        <h2 class="text-xl font-bold">Book This Driver</h2>

                    </div>

                    <form id="driverBookingForm" class="p-6 space-y-4 text-gray-700">
                        @csrf
                        <input type="hidden" name="driver_id" value="{{ $driver->id }}">
                        <input type="hidden" name="passenger_id" value="{{ $passenger->id ?? '' }}">

                        {{-- A container for general form messages (success or non-field errors) --}}
                        {{-- <div id="form-message" class="hidden"></div> --}}
                        @php
                            $today = now()->toDateString();
                            $booked = collect($bookedDates);

                            // Start checking from today onward until you find a free date
                            $defaultDate = $today;
                            while ($booked->contains($defaultDate)) {
                                $defaultDate = \Carbon\Carbon::parse($defaultDate)->addDay()->toDateString();
                            }
                        @endphp

                        {{-- Date Picker --}}
                        <div>
                            <label for="date-picker" class="text-sm font-medium text-gray-700">
                                Select Date <span class="text-red-500">*</span>
                            </label>

                            <div x-data="{ bookedDates: {{ json_encode($bookedDates) }} }" x-init="flatpickr($refs.dateInput, {
                                altInput: true,
                                altFormat: 'F j, Y',
                                dateFormat: 'Y-m-d',
                                minDate: 'today',
                                disable: bookedDates,
                                defaultDate: '{{ $defaultDate }}' // ✅ set first available date
                            })" class="relative">

                                <input name="date" x-ref="dateInput" id="date-picker"
                                    value="{{ old('date', $defaultDate) }}" type="text"
                                    placeholder="Select a date"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                      focus:outline-none focus:ring-[var(--primary)] focus:border-[var(--primary)] cursor-pointer">

                                <div
                                    class="absolute inset-y-0 right-0 top-1 flex items-center px-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0
                      00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>

                            {{-- Placeholder for AJAX validation error --}}
                            <span id="date-error" class="text-red-500 text-sm mt-1"></span>
                        </div>


                        {{-- From / To --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="from" class="text-sm font-medium">From <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="from" value="{{ old('from') }}"
                                    placeholder="Source" id="from"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <span id="from-error" class="text-red-500 text-sm mt-1"></span>
                            </div>
                            <div>
                                <label for="to" class="text-sm font-medium">To <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="to" placeholder="Destination"
                                    value="{{ old('to') }}" id="to"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <span id="to-error" class="text-red-500 text-sm mt-1"></span>
                            </div>
                        </div>

                        {{-- Departure Time --}}
                        <div>
                            <label for="flatpickr-departure-time" class="text-sm font-medium">Departure Time <span
                                    class="text-red-500">*</span></label>
                            <input id="flatpickr-departure-time" name="departure_time"
                                value="{{ old('departure_time') }}" type="text" placeholder="HH:MM AM/PM"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <span id="departure_time-error" class="text-red-500 text-sm mt-1"></span>
                        </div>

                        {{-- Payment Type (Alpine.js) --}}
                        <div x-data="{ open: false, selected: '{{ old('payment_type', '') }}', placeholder: 'Select a Payment Type' }" class="relative">
                            <label class="text-sm font-medium">Payment Type <span
                                    class="text-red-500">*</span></label>
                            <input type="hidden" name="payment_type" x-model="selected">
                            <button type="button" @click="open = !open"
                                class="mt-1 relative w-full bg-white border cursor-pointer border-gray-300 rounded-md shadow-sm pl-3 pr-10 py-2 text-left">
                                <span class="block truncate" :class="{ 'text-gray-500': !selected }"
                                    x-text="selected ? selected.charAt(0).toUpperCase() + selected.slice(1) : placeholder"></span>
                                <span
                                    class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none"><svg
                                        class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 3a.75.75 0 01.53.22l3.5 3.5a.75.75 0 01-1.06 1.06L10 4.81 6.53 8.28a.75.75 0 01-1.06-1.06l3.5-3.5A.75.75 0 0110 3zm-3.72 9.28a.75.75 0 011.06 0L10 15.19l3.47-3.47a.75.75 0 111.06 1.06l-4 4a.75.75 0 01-1.06 0l-4-4a.75.75 0 010-1.06z"
                                            clip-rule="evenodd" />
                                    </svg></span>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute z-10 mt-1 w-full bg-white shadow-lg rounded-md border" x-cloak>
                                <ul class="py-1">
                                    <li @click="selected = 'online'; open = false"
                                        class="text-gray-900 cursor-pointer py-2 px-4 hover:bg-gray-100">Online</li>
                                    <li @click="selected = 'cash'; open = false"
                                        class="text-gray-900 cursor-pointer py-2 px-4 hover:bg-gray-100">Cash</li>
                                </ul>
                            </div>
                            <span id="payment_type-error" class="text-red-500 text-sm mt-1"></span>
                        </div>

                        {{-- Booking Type --}}
                        <div x-data="{ open: false, selected: '{{ old('booking_type', '') }}', placeholder: 'Select a Booking Type' }" class="relative">
                            <label class="text-sm font-medium">Booking Type <span
                                    class="text-red-500">*</span></label>
                            <input type="hidden" name="booking_type" x-model="selected">
                            <button type="button" @click="open = !open"
                                class="mt-1 relative w-full bg-white border border-gray-300 rounded-md shadow-sm pl-3 pr-10 py-2 text-left">
                                <span class="block truncate capitalize" :class="{ 'text-gray-500': !selected }"
                                    x-text="selected ? selected.replace('-', ' ') : placeholder"></span>
                                <span
                                    class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none"><svg
                                        class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 3a.75.75 0 01.53.22l3.5 3.5a.75.75 0 01-1.06 1.06L10 4.81 6.53 8.28a.75.75 0 01-1.06-1.06l3.5-3.5A.75.75 0 0110 3zm-3.72 9.28a.75.75 0 011.06 0L10 15.19l3.47-3.47a.75.75 0 111.06 1.06l-4 4a.75.75 0 01-1.06 0l-4-4a.75.75 0 010-1.06z"
                                            clip-rule="evenodd" />
                                    </svg></span>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute z-10 mt-1 w-full bg-white shadow-lg rounded-md border" x-cloak>
                                <ul class="py-1">
                                    <li @click="selected = 'one-way'; open = false"
                                        class="text-gray-900 cursor-pointer py-2 px-4 hover:bg-gray-100">One-way</li>
                                    <li @click="selected = 'round-trip'; open = false"
                                        class="text-gray-900 cursor-pointer py-2 px-4 hover:bg-gray-100">Round-trip
                                    </li>
                                    <li @click="selected = 'tour'; open = false"
                                        class="text-gray-900 cursor-pointer py-2 px-4 hover:bg-gray-100">Tour</li>
                                </ul>
                            </div>
                            <span id="booking_type-error" class="text-red-500 text-sm mt-1"></span>
                        </div>

                        {{-- Notes --}}
                        <div>
                            <label for="notes" class="text-sm font-medium">Notes</label>
                            <textarea rows="4" name="notes" placeholder="Additional Notes" id="notes"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                            <span id="notes-error" class="text-red-500 text-sm mt-1"></span>
                        </div>

                        <button type="submit"
                            class="w-full bg-primary text-white py-3 px-4 rounded-lg font-semibold hover:bg-primary-700 transition">
                            Submit Booking
                        </button>
                    </form>


                </div>
            </div>
        </div>



        <div id="driver-reviews-skeleton">
            @include('frontend.partials.review-skeleton')
        </div>
        <!-- Customer Review Slider Section -->
        <section id="driver-reviews-content" style="display: none;" class="py-16 px-4 sm:px-10 bg-gray-50 relative">

            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Recent <span
                    class="text-primary">Reviews</span></h2>
            @if ($driver_feedbacks->count() > 0)
                <div class="review-slider driver-review-slider mt-8">
                    @forelse ($driver_feedbacks as $review)
                        <div class="px-2 py-4">
                            <div
                                class="bg-white rounded-lg shadow-md p-6 text-center border border-gray-100 hover:shadow-lg transition-shadow duration-300">
                                <div class="inline-block p-2 bg-blue-100 rounded-full mb-4">
                                    <img class="h-16 w-16 rounded-full object-cover"
                                        src="{{ $review->passenger->user->profile_picture ? Storage::url($review->passenger->user->profile_picture) : 'https://i.pravatar.cc/80?u=' . $review->passenger->id }}"
                                        alt="{{ $review->passenger->name }}">
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">{{ $review->passenger->name }}</h3>
                                <div class="flex justify-center my-3">
                                    <span class="text-yellow-400 text-lg">
                                        @php
                                            $fullStars = floor($review->rating);
                                            $hasHalfStar = $review->rating - $fullStars >= 0.5;
                                        @endphp
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $fullStars)
                                                ★
                                            @elseif ($hasHalfStar && $i == $fullStars + 1)
                                                ⯪
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                    </span>
                                </div>
                                <p class="text-gray-600 text-sm leading-relaxed">"{{ $review->message }}"</p>
                                <p class="text-xs text-gray-500 mt-4">{{ $review->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 text-lg">No reviews yet for this driver.</p>
                    @endforelse
                </div>
            @else
                <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No
                    reviews
                    found for this driver.</div>
            @endif
        </section>

    </section>

    {{-- Add these to your main layout's body or push them here --}}


    @push('scripts')
        <script src="{{ asset('assets/js/jquery.js') }}"></script>
        <script src="{{ asset('assets/js/nepali_date.js') }}" type="text/javascript"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
        <script src="{{ asset('assets/js/flatpicker.js') }}"></script>
        <script src="{{ asset('assets/js/scroll-page.js') }}"></script>

        <script>
            (function($) {



                $('#driver-reviews-content').hide(); // <-- 1. ADD THIS LINE

                $(window).on('load', function() {
                    const minimumLoaderTime = 2000;

                    setTimeout(function() {
                        function showContent() {
                            $('[id$="-skeleton"]').fadeOut(300);

                            $('#driver-reviews-content').fadeIn(500,
                            initializeDriverReviewSlider); // <-- 2. ADD THIS LINE
                        }

                        showContent();

                    }, minimumLoaderTime);
                });



                // 3. ADD THIS ENTIRE FUNCTION
                // Function to initialize the driver review slider
                function initializeDriverReviewSlider() {
                    // Check if the slider element exists and has slides before initializing
                    // Initialize Slick Slider for reviews with error handling
                    try {
                        if ($('.driver-review-slider').length) {
                            $('.driver-review-slider').slick({
                                slidesToShow: 3,
                                slidesToScroll: 1,
                                autoplay: true,
                                autoplaySpeed: 3000,
                                arrows: true,
                                dots: true,
                                infinite: true,
                                pauseOnHover: true,
                                centerMode: true,
                                centerPadding: '20px',
                                prevArrow: `
  <button type="button" class="slick-prev custom-slick-arrow">
    <svg class="w-10 h-10 text-[var(--primary)]" fill="none"  stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
    </svg>
  </button>`,
                                nextArrow: `
  <button type="button" class="slick-next custom-slick-arrow">
    <svg class="w-10 h-10 text-[var(--primary)]" stroke="currentColor" fill="none"  stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
    </svg>
  </button>`,

                                responsive: [{
                                        breakpoint: 1024,
                                        settings: {
                                            slidesToShow: 2,
                                            slidesToScroll: 1,
                                            centerMode: true,
                                            centerPadding: '15px'
                                        }
                                    },
                                    {
                                        breakpoint: 640,
                                        settings: {
                                            slidesToShow: 1,
                                            slidesToScroll: 1,
                                            centerMode: true,
                                            centerPadding: '10px',
                                            arrows: false,
                                            fade: true
                                        }
                                    }
                                ]
                            }).on('init', function() {
                                console.log('Slick Slider initialized');
                            }).on('reInit', function() {
                                console.log('Slick Slider reinitialized');
                            });
                        } else {
                            console.error('Slick Slider container #driver-review-slider not found');
                        }
                    } catch (e) {
                        console.error('Slick Slider initialization failed:', e);
                    }
                }

            })(jQuery);

            $(document).ready(function() {
                console.log('jQuery document ready');

                // Initialize Flatpickr for departure time
                flatpickr("#flatpickr-departure-time", {
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i:S",
                    altInput: true,
                    altFormat: "h:i K",
                    time_24hr: false
                });



                // AJAX form submission
                const form = $('#driverBookingForm');
                const submitButton = form.find('button[type="submit"]');
                const originalButtonText = submitButton.html();

                form.on('submit', function(e) {
                    e.preventDefault();

                    submitButton.prop('disabled', true).html(`
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg> Processing...
            `);
                    clearErrors();

                    $.ajax({
                        url: "{{ route('driver-booking.store') }}",
                        method: 'POST',
                        data: form.serialize(),
                        dataType: 'json',
                        success: function(response) {
                            console.log('AJAX Success:', response);
                            form[0].reset();
                            $('#date-picker').val('');
                            $('#flatpickr-departure-time').val('');
                            $('.relative[x-data]').each(function() {
                                if (this.__x && this.__x.data.hasOwnProperty('selected')) {
                                    this.__x.data.selected = '';
                                }
                            });

                            showToast('success', response.message);
                        },
                        error: function(jqXHR) {
                            console.log('AJAX Error:', jqXHR);
                            let errorMessage = 'An unexpected error occurred.';
                            if (jqXHR.status === 422) {
                                displayErrors(jqXHR.responseJSON.errors);
                                errorMessage = 'Please check the form for errors.';
                            } else {
                                errorMessage = jqXHR.responseJSON?.message || errorMessage;
                            }
                            showToast('error', errorMessage);
                        },
                        complete: function() {
                            submitButton.prop('disabled', false).html(originalButtonText);
                        }
                    });
                });

                function displayErrors(errors) {
                    for (const field in errors) {
                        $(`#${field}-error`).text(errors[field][0]);
                    }
                }

                function clearErrors() {
                    form.find('span[id$="-error"]').text('');
                }
            });
        </script>
    @endpush

</x-frontend-layout>
