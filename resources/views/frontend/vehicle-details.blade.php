<x-frontend-layout :meta_keywords="$meta_keywords" :meta_description="$meta_description">
    <section class="container mx-auto py-8 px-2">
        <!-- Image Gallery -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- Main Image -->
            <div class="w-full aspect-[600/317] lg:aspect-auto rounded-lg shadow-md overflow-hidden">
                <img src="{{ count($vehicle->pictures) > 0 ? asset(Storage::url($vehicle->pictures[0])) : 'https://via.placeholder.com/600x317' }}" 
                     alt="{{ $vehicle->name }}" id="main-vehicle-image" class="w-full h-full object-cover">
            </div>
            <!-- Thumbnails -->
            <div class="grid grid-cols-2 grid-rows-2 gap-4">
                @for ($i = 1; $i < 5; $i++)
                    @if(isset($vehicle->pictures[$i]))
                    <div class="w-full aspect-[4/2] rounded-lg shadow-md overflow-hidden">
                        <img src="{{ asset(Storage::url($vehicle->pictures[$i])) }}" 
                             alt="{{ $i . $vehicle->name }}" 
                             class="w-full h-full object-cover thumbnail-image cursor-pointer">
                    </div>
                    @endif
                @endfor
            </div>
        </div>

        <!-- Details and Form Section -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Details -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Vehicle Details -->
                <div>
                    <span class="inline-block px-3 py-1 rounded-full font-semibold text-sm
                        {{ $vehicle->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $vehicle->status == 'active' ? 'Available to Book' : 'Unavailable' }}
                    </span>
                    <h1 class="text-3xl font-bold text-primary mt-2">{{ $vehicle->name }}</h1>
                    <p class="text-sm text-gray-500 mt-1">{{ collect($vehicle->tags)->implode(' | ') }}</p>
                    <div class="vehicle-description prose max-w-none text-gray-700 mt-4">
                        {!! $vehicle->description !!}
                    </div>
                </div>

                <!-- Vehicle Features -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Vehicle Features:</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-x-4 gap-y-5 text-gray-700">
                        @if($vehicle->seat)
                        <div class="flex items-center gap-2">
                            <svg class="h-6 w-6 text-primary" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                      d="M8.482 18h9.49c1.12 0 2.028-.892 2.028-1.993c0-1.507-2.028-1.993-2.028-1.993S14.284 12.596 10 14c0 0-.139-5.127-2.29-10.83c-.425-1.124-1.809-1.508-2.825-.843a1.94 1.94 0 0 0-.846 2.01l2.454 12.06A2.02 2.02 0 0 0 8.482 18m4.018-7.5H18M16 18l-3 4m0 0H8m5 0h5"/>
                            </svg>
                            <span>{{ $vehicle->seat }} Seaters</span>
                        </div>
                        @endif
                        @if($vehicle->fuel_type)
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" width="24" height="24" viewBox="0 0 24 24">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M3 22h12M4 9h10m0 13V4a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v18m10-9h2a2 2 0 0 1 2 2v2a2 2 0 0 0 2 2a2 2 0 0 0 2-2V9.83a2 2 0 0 0-.59-1.42L18 5"/>
                            </svg>
                            <span>{{ ucfirst($vehicle->fuel_type) }}</span>
                        </div>
                        @endif
                        @if($vehicle->transmission)
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" width="24" height="24" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M4 21q-1.25 0-2.125-.875T1 18q0-.975.563-1.75T3 15.175v-6.35q-.875-.3-1.437-1.075T1 6q0-1.25.875-2.125T4 3t2.125.875T7 6q0 .975-.562 1.75T5 8.825V11h6V8.825q-.875-.3-1.437-1.075T9 6q0-1.25.875-2.125T12 3t2.125.875T15 6q0 .975-.562 1.75T13 8.825V11h5q.425 0 .713-.287T19 10V8.825q-.875-.3-1.437-1.075T17 6q0-1.25.875-2.125T20 3t2.125.875T23 6q0 .975-.562 1.75T21 8.825V10q0 1.25-.875 2.125T18 13h-5v2.175q.875.3 1.438 1.075T15 18q0 1.25-.875 2.125T12 21t-2.125-.875T9 18q0-.975.563-1.75T11 15.175V13H5v2.175q.875.3 1.438 1.075T7 18q0 1.25-.875 2.125T4 21m0-2q.425 0 .713-.288T5 18t-.288-.712T4 17t-.712.288T3 18t.288.713T4 19M4 7q.425 0 .713-.288T5 6t-.288-.712T4 5t-.712.288T3 6t.288.713T4 7m8 12q.425 0 .713-.288T13 18t-.288-.712T12 17t-.712.288T11 18t.288.713T12 19m0-12q.425 0 .713-.288T13 6t-.288-.712T12 5t-.712.288T11 6t.288.713T12 7m8 0q.425 0 .713-.288T21 6t-.288-.712T20 5t-.712.288T19 6t.288.713T20 7m0-1"/>
                            </svg>
                            <span>{{ $vehicle->transmission == "Automatic" ? "Auto" : $vehicle->transmission }}</span>
                        </div>
                        @endif
                        @if($vehicle->ac)
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" width="16" height="16" viewBox="0 0 16 16">
                                <path fill="currentColor" d="M4 21q-1.25 0-2.125-.875T1 18q0-.975.563-1.75T3 15.175v-6.35q-.875-.3-1.437-1.075T1 6q0-1.25.875-2.125T4 3t2.125.875T7 6q0 .975-.562 1.75T5 8.825V11h6V8.825q-.875-.3-1.437-1.075T9 6q0-1.25.875-2.125T12 3t2.125.875T15 6q0 .975-.562 1.75T13 8.825V11h5q.425 0 .713-.287T19 10V8.825q-.875-.3-1.437-1.075T17 6q0-1.25.875-2.125T20 3t2.125.875T23 6q0 .975-.562 1.75T21 8.825V10q0 1.25-.875 2.125T18 13h-5v2.175q.875.3 1.438 1.075T15 18q0 1.25-.875 2.125T12 21t-2.125-.875T9 18q0-.975.563-1.75T11 15.175V13H5v2.175q.875.3 1.438 1.075T7 18q0 1.25-.875 2.125T4 21m0-2q.425 0 .713-.288T5 18t-.288-.712T4 17t-.712.288T3 18t.288.713T4 19M4 7q.425 0 .713-.288T5 6t-.288-.712T4 5t-.712.288T3 6t.288.713T4 7m8 12q.425 0 .713-.288T13 18t-.288-.712T12 17t-.712.288T11 18t.288.713T12 19m0-12q.425 0 .713-.288T13 6t-.288-.712T12 5t-.712.288T11 6t.288.713T12 7m8 0q.425 0 .713-.288T21 6t-.288-.712T20 5t-.712.288T19 6t.288.713T20 7m0-1"/>
                            </svg>
                            <span>AC</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Form -->
            <div class="sticky top-8">
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-primary text-white text-center py-4">
                        <h2 class="text-xl font-bold">Book This Vehicle</h2>
                    </div>
                    <form id="vehicleBookingForm" class="p-6 space-y-4 text-gray-700">
                        @csrf
                        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                        <input type="hidden" name="passenger_id" value="{{ $passenger->id ?? '' }}">
                        <input type="hidden" name="car_owner_id" value="{{ $vehicle->carOwner->id ?? null }}">
                        <input type="hidden" name="vehicle_type_id" value="{{ $vehicle->vehicleType->id ?? null }}">
                        @php
                            $today = now()->toDateString();
                            $booked = collect($bookedDates);
                            $defaultDate = $today;
                            while ($booked->contains($defaultDate)) {
                                $defaultDate = \Carbon\Carbon::parse($defaultDate)->addDay()->toDateString();
                            }
                        @endphp
                        <!-- Full Name -->
                        <div>
                            <label for="name" class="text-sm font-medium">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name ?? '') }}" 
                                   placeholder="Enter your full name" id="name" 
                                   class="mt-1 block w-full border-gray-300 focus:ring-[var(--primary)] rounded-md shadow-sm">
                            <span id="name-error" class="text-red-500 text-sm mt-1"></span>
                        </div>
                        <!-- Passengers & Luggages -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="passengers" class="text-sm font-medium">Passengers <span class="text-red-500">*</span></label>
                                <input type="number" name="passengers" value="{{ old('passengers') }}" 
                                       placeholder="e.g: 4" id="passengers" 
                                       class="mt-1 block w-full border-gray-300 focus:ring-[var(--primary)] rounded-md shadow-sm">
                                <span id="passengers-error" class="text-red-500 text-sm mt-1"></span>
                            </div>
                            <div>
                                <label for="luggages" class="text-sm font-medium">Luggages <span class="text-red-500">*</span></label>
                                <input type="number" name="luggages" placeholder="e.g: 2" value="{{ old('luggages') }}" 
                                       id="luggages" class="mt-1 block w-full border-gray-300 focus:ring-[var(--primary)] rounded-md shadow-sm">
                                <span id="luggages-error" class="text-red-500 text-sm mt-1"></span>
                            </div>
                        </div>
                        <!-- Date Picker -->
                        <div>
                            <label for="date-picker" class="text-sm font-medium">Select Date <span class="text-red-500">*</span></label>
                            <div x-data="{ bookedDates: {{ json_encode($bookedDates) }} }" 
                                 x-init="flatpickr($refs.dateInput, { altInput: true, altFormat: 'F j, Y', dateFormat: 'Y-m-d', minDate: 'today', disable: bookedDates, defaultDate: '{{ $defaultDate }}' })" 
                                 class="relative">
                                <input name="date" x-ref="dateInput" id="date-picker" value="{{ old('date', $defaultDate) }}" 
                                       type="text" placeholder="Select a date" 
                                       class="mt-1 block w-full border-gray-300 focus:ring-[var(--primary)] rounded-md shadow-sm cursor-pointer">
                                <div class="absolute inset-y-0 right-0 top-1 flex items-center px-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                            <span id="date-error" class="text-red-500 text-sm mt-1"></span>
                        </div>
                        <!-- From / To -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="from" class="text-sm font-medium">From <span class="text-red-500">*</span></label>
                                <input type="text" name="from" value="{{ old('from') }}" placeholder="Source" id="from" 
                                       class="mt-1 block w-full border-gray-300 focus:ring-[var(--primary)] rounded-md shadow-sm">
                                <span id="from-error" class="text-red-500 text-sm mt-1"></span>
                            </div>
                            <div>
                                <label for="to" class="text-sm font-medium">To <span class="text-red-500">*</span></label>
                                <input type="text" name="to" placeholder="Destination" value="{{ old('to') }}" id="to" 
                                       class="mt-1 block w-full border-gray-300 focus:ring-[var(--primary)] rounded-md shadow-sm">
                                <span id="to-error" class="text-red-500 text-sm mt-1"></span>
                            </div>
                        </div>
                        <!-- Departure Time -->
                        <div>
                            <label for="flatpickr-departure-time" class="text-sm font-medium">Departure Time <span class="text-red-500">*</span></label>
                            <input id="flatpickr-departure-time" name="departure_time" value="{{ old('departure_time') }}" 
                                   type="text" placeholder="HH:MM AM/PM" 
                                   class="mt-1 block w-full border-gray-300 focus:ring-[var(--primary)] rounded-md shadow-sm">
                            <span id="departure_time-error" class="text-red-500 text-sm mt-1"></span>
                        </div>
                        <!-- Notes -->
                        <div>
                            <label for="notes" class="text-sm font-medium">Notes</label>
                            <textarea rows="3" name="notes" placeholder="Any special requests?" id="notes" 
                                      class="mt-1 block w-full border-gray-300 focus:ring-[var(--primary)] rounded-md shadow-sm">{{ old('notes') }}</textarea>
                            <span id="notes-error" class="text-red-500 text-sm mt-1"></span>
                        </div>
                        <button type="submit" class="w-full bg-primary text-white py-3 px-4 rounded-lg font-semibold hover:bg-primary-700 transition">
                            Submit Booking
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Skeleton Loader for Reviews -->
        <div id="vehicle-reviews-skeleton">
            @include('frontend.partials.review-skeleton')
        </div>

        <!-- Recent Reviews Section -->
        <section id="vehicle-reviews-content" style="display: none;" class="py-16 px-4 sm:px-10 bg-gray-50 relative">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Recent <span class="text-primary">Reviews</span></h2>
            @if($vehicle_reviews->count() > 0)
            <div class="review-slider vehicle-review-slider mt-8 owl-carousel">
                @forelse ($vehicle_reviews as $review)
                <div class="px-2 py-4">
                    <div class="bg-white rounded-lg shadow-md p-6 text-center border border-gray-100 hover:shadow-lg transition-shadow duration-300">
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
                <p class="text-center text-gray-500 text-lg">No reviews yet for this vehicle.</p>
                @endforelse
            </div>
            @else
            <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">
                No reviews found for this vehicle.
            </div>
            @endif
        </section>
    </section>

    @push('styles')
        <!-- Replace Slick Slider CSS with Owl Carousel CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
        <!-- Existing CSS for consistent styling -->
        
    @endpush

   @push('scripts')
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="{{ asset('assets/js/flatpicker.js') }}"></script>
    <script src="{{ asset('assets/js/custom/vehicle-details.js') }}"></script>
    <script>
        (function($) {
            // Hide reviews content initially
            $('#vehicle-reviews-content').hide();

            // Show content after minimum loader time
            $(window).on('load', function() {
                const minimumLoaderTime = 2000;
                setTimeout(function() {
                    $('[id$="-skeleton"]').fadeOut(300);
                    $('#vehicle-reviews-content').fadeIn(500, initializeVehicleReviewSlider);
                }, minimumLoaderTime);
            });

            // Initialize Owl Carousel for vehicle reviews
            function initializeVehicleReviewSlider() {
                try {
                    if ($('.vehicle-review-slider').length && $('.vehicle-review-slider').children().length > 0) {
                        $('.vehicle-review-slider').owlCarousel({
                            items: 3,
                            loop: true,
                            autoplay: true,
                            autoplayTimeout: 3000,
                            autoplayHoverPause: true,
                            center: true,
                            margin: 16,
                            nav: true,
                            dots: true,
                            navText: [
                                '<button type="button" class="owl-prev"></button>',
                                '<button type="button" class="owl-next"></button>'
                            ],
                            responsive: {
                                0: {
                                    items: 1,
                                    center: true,
                                    margin: 10,
                                    nav: false,
                                    stagePadding: 10
                                },
                                640: {
                                    items: 2,
                                    center: true,
                                    margin: 15,
                                    stagePadding: 15
                                },
                                1024: {
                                    items: 3,
                                    center: true,
                                    margin: 16,
                                    stagePadding: 20
                                }
                            }
                        }).on('initialized.owl.carousel', function() {
                            console.log('Vehicle Review Slider initialized');
                        }).on('changed.owl.carousel', function() {
                            console.log('Vehicle Review Slider changed');
                        });
                    } else {
                        console.warn('Vehicle Review Slider container not found or has no slides');
                    }
                } catch (e) {
                    console.error('Vehicle Review Slider initialization failed:', e);
                }
            }

            $(document).ready(function() {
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
                const form = $('#vehicleBookingForm');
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
                        url: "{{ route('vehicle-booking.store') }}",
                        method: 'POST',
                        data: form.serialize(),
                        dataType: 'json',
                        success: function(response) {
                            form[0].reset();
                            $('#flatpickr-departure-time').val('');
                            showToast('success', response.message);
                        },
                        error: function(jqXHR) {
                            let errorMessage = 'An unexpected error occurred.';
                            if (jqXHR.status === 422) {
                                displayErrors(jqXHR.responseJSON.errors);
                                errorMessage = jqXHR.responseJSON.message || 'Please check the form for errors.';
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
        })(jQuery);
    </script>
    @endpush
</x-frontend-layout>