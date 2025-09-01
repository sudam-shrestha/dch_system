<x-frontend-layout>


    {{-- ====================================================== --}}
    {{-- Block 1: Hero Section                                  --}}
    {{-- ====================================================== --}}
    <div class="relative ml-4 sm:ml-6 md:ml-9">
        <div id="hero-content">
            <section class="mt-6 sm:mt-8 md:mt-[50px] selection:bg-[var(--primary)] selection:text-white">
                <div class="hero-section grid grid-cols-1 md:grid-cols-2 items-center pb-4 sm:pb-5">
                    <div class="ml-2 sm:ml-4 md:ml-16 order-last md:order-first flex justify-center flex-col">
                        <p
                            class="font-bold text-gray-800 text-[28px] sm:text-[34px] md:text-[48px] break-words text-primary">
                            {!! $about->hero_title ?? 'About Us' !!}
                        </p>
                        <p class="mt-2 sm:mt-3 md:mt-4 break-words font-normal text-[16px] sm:text-[18px]">
                            {!! $about->hero_description ??
                                'We offer a wide range of cars and drivers that suits your needs. Best fit for weekend, business trip or adventure.' !!}
                        </p>
                        <div class="text-white py-4 sm:py-6 flex flex-col sm:flex-row gap-2 sm:gap-3">
                            @auth
                                {{-- Your Auth Buttons --}}
                            @else
                                <x-main-button href="{{ route('register') }}"
                                    class="w-full sm:w-auto h-10 sm:h-12 !gap-1 sm:!gap-2">
                                    <h3 class="font-semibold text-sm sm:text-base">Get Started</h3>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        fill="currentColor" class="bi bi-chevron-right w-4 h-4 sm:w-5 sm:h-5"
                                        viewBox="0 0 16 16">
                                        <path fill-rule="evenodd"
                                            d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708" />
                                    </svg>
                                </x-main-button>
                            @endauth
                        </div>
                    </div>
                    <div class="order-first md:order-last overflow-hidden px-2 sm:px-3 md:px-0">
                        <div class="hero-image-slider">
                            @if (is_array($about?->images) && count($about->images) > 0)
                                @foreach ($about->images as $key => $image)
                                    <div class="slide"><img class="w-full h-auto md:h-[400px] object-cover"
                                            src="{{ Storage::url($image) }}" alt="Hero Image {{ $key + 1 }}"
                                            onerror="this.src='{{ asset('images/header_car.png') }}'"></div>
                                @endforeach
                            @elseif($about?->image)
                                <div class="slide"><img class="w-full h-auto md:h-[400px] object-cover"
                                        src="{{ Storage::url($about->image) }}" alt="Hero Image 1"
                                        onerror="this.src='{{ asset('images/header_car.png') }}'"></div>
                            @else
                                <div class="slide"><img class="w-full h-auto md:h-[400px] object-cover"
                                        src="{{ asset('images/header_car.png') }}" alt="Hero Image"></div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div id="hero-skeleton" class="absolute top-0 left-0 w-full h-full bg-white z-10">
            @include('frontend.partials.hero-skeleton')
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- Block 2: Our Vision Section                          --}}
    {{-- ====================================================== --}}

    <div class="relative w-full mx-auto px-0 our-vision">
        <div id="our-vision-content">
            <section class="my-6 sm:my-8 lg:my-10 selection:bg-[var(--primary)] selection:text-white">
                <div class="gap-4 sm:gap-6 lg:gap-8 mb-4 sm:mb-6 lg:mb-8">
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-medium text-center my-2">Our Vision</h2>
                    <div
                        class="max-w-3xl sm:max-w-4xl lg:max-w-5xl mx-auto px-4 sm:px-6 lg:px-12 prose prose-sm sm:prose-base md:prose-lg text-center overflow-x-hidden">
                        {!! $about->vision_description ?? 'Our vision is to revolutionize the way people travel...' !!}
                    </div>
                </div>
                <div
                    class="bg-[var(--light-primary)] py-4 sm:py-6 lg:py-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 px-4 sm:px-6 lg:px-8 w-full mx-auto overflow-x-hidden justify-items-center">
                    <div
                        class="box bg-white flex flex-col items-center px-4 sm:px-6 lg:px-6 py-4 sm:py-5 lg:py-6 w-full min-w-[150px] sm:min-w-[200px] flex-1 rounded-lg shadow hover:shadow-lg transition-shadow mx-auto">
                        <div class="flex items-center gap-1 sm:gap-2">
                            <h3 class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-primary"
                                id="years-of-services"></h3>
                            <span class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-primary">+</span>
                        </div>
                        <p class="font-normal text-base sm:text-lg lg:text-xl text-primary text-center">Years of
                            services</p>
                    </div>
                    <div
                        class="box bg-white flex flex-col items-center px-4 sm:px-6 lg:px-6 py-4 sm:py-5 lg:py-6 w-full min-w-[150px] sm:min-w-[200px] flex-1 rounded-lg shadow hover:shadow-lg transition-shadow mx-auto">
                        <div class="flex items-center gap-1 sm:gap-2">
                            <h3 class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-primary" id="secure-percent">
                            </h3>
                            <span class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-primary">+</span>
                        </div>
                        <p class="font-normal text-base sm:text-lg lg:text-xl text-primary text-center">Secure</p>
                    </div>
                    <div
                        class="box bg-white flex flex-col items-center px-4 sm:px-6 lg:px-6 py-4 sm:py-5 lg:py-6 w-full min-w-[150px] sm:min-w-[200px] flex-1 rounded-lg shadow hover:shadow-lg transition-shadow mx-auto">
                        <div class="flex items-center gap-1 sm:gap-2">
                            <h3 class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-primary"
                                id="positive-review"></h3>
                            <span class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-primary">+</span>
                        </div>
                        <p class="font-normal text-base sm:text-lg lg:text-xl text-primary text-center">Positive reviews
                        </p>
                    </div>
                    <div
                        class="box bg-white flex flex-col items-center px-4 sm:px-6 lg:px-6 py-4 sm:py-5 lg:py-6 w-full min-w-[150px] sm:min-w-[200px] flex-1 rounded-lg shadow hover:shadow-lg transition-shadow mx-auto">
                        <div class="flex items-center gap-1 sm:gap-2">
                            <h3 class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-primary" id="rider-count">
                            </h3>
                            <span class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-primary">+</span>
                        </div>
                        <p class="font-normal text-base sm:text-lg lg:text-xl text-primary text-center">Riders</p>
                    </div>
                </div>
            </section>
        </div>
        <div id="our-vision-skeleton"
            class="absolute top-0 left-0 w-full max-w-full max-w-[100vw] h-full bg-white z-10 overflow-x-hidden">
            @include('frontend.partials.about-vision-skeleton')
        </div>
    </div>


    {{-- ====================================================== --}}
    {{-- Block 3: CEO & Team Section                          --}}
    {{-- ====================================================== --}}
    <div class="relative">
        <div id="team-content">
            <section
                class="my-1 sm:my-2 flex flex-col justify-center items-center selection:bg-[var(--primary)] selection:text-white">
                <div class="flex flex-col items-center gap-4 sm:gap-[50px] text-center mb-4 sm:mb-[30px]">
                    @if ($about && $about->CEO_image)
                        <img src="{{ Storage::url($about->CEO_image) }}"
                            class="rounded-full w-[150px] sm:w-[181px] h-[150px] sm:h-[186px] object-contain"
                            alt="CEO-img">
                    @else
                        <img src="{{ asset('images/CEO.png') }}"
                            class="rounded-full w-[150px] sm:w-[181px] h-[150px] sm:h-[186px] object-contain"
                            alt="CEO-img">
                    @endif
                    <p class="font-normal text-[16px] sm:text-[18px]">{{ $about->CEO_title ?? 'A word from our CEO' }} -
                        <span class="font-bold">{{ $about->CEO_name ?? 'John Doe' }}</span></p>
                </div>
                <div class="text-center flex justify-center items-center break-words">
                    <div class="max-w-xl sm:max-w-4xl mx-auto prose prose-sm sm:prose-lg text-center gap-2">
                        @if ($about && $about->CEO_quotes && is_array($about->CEO_quotes))
                            @foreach ($about->CEO_quotes as $quote)
                                <p>"{!! nl2br(e($quote)) !!}"</p>
                            @endforeach
                        @else
                            <p>Lorem ipsum dolor sit amet consectetur adipiscing elit...</p>
                        @endif
                    </div>
                </div>
            </section>
            <section
                class="my-1 sm:my-2 flex flex-col justify-center py-4 sm:py-[40px] px-4 sm:px-[80px] items-center selection:bg-[var(--primary)] selection:text-white">
                <h3 class="text-3xl sm:text-4xl md:text-5xl font-medium text-center">Meet Our Team</h3>
                @if ($about && $about->teamMembers)
                    <div
                        class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-[40px] mt-4 sm:mt-[40px]">
                        @forelse($about->teamMembers as $key => $teamMember)
                            <div class="team-member flex flex-col items-center">
                                <div class="mb-1"><img src="{{ Storage::url($teamMember->image) }}"
                                        class="rounded-full w-[150px] sm:w-[181px] h-[150px] sm:h-[186px] object-cover"
                                        alt="Team Member {{ $key }}"></div>
                                <p
                                    class="flex flex-col py-1 sm:py-[10px] px-1 sm:px-[10px] text-[12px] sm:text-[14px] text-center">
                                    <span
                                        class="block font-medium text-[18px] sm:text-[20px]">{{ $teamMember->name }}</span><span
                                        class="block font-normal">{{ $teamMember->position }}</span></p>
                            </div>
                        @empty
                            <div class="col-span-full text-center">No team members found</div>
                        @endforelse
                    </div>
                @else
                    <div class="text-center">No team members found</div>
                @endif
            </section>
        </div>
        <div id="team-skeleton" class="absolute top-0 left-0 w-full h-full bg-white z-10">
            @include('frontend.partials.about-team-skeleton')
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- Block 4: Our Services Section                        --}}
    {{-- ====================================================== --}}
<div class="relative">
    <div id="services-content">
        <section class="flex flex-col items-center justify-center px-4 sm:px-12 py-8 sm:py-16 mb-10 sm:mb-20 selection:bg-[var(--primary)] selection:text-white">
            
            <!-- Section Heading -->
            <h3 class="text-3xl sm:text-4xl md:text-5xl font-semibold text-center mb-10">
                Our Services
            </h3>

            @if ($about && $about->services)
                <!-- Services Grid -->
                <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
                    @forelse($about->services as $service)
                        <div class="bg-white rounded-2xl shadow-md p-6 sm:p-8 flex flex-col gap-4 hover:shadow-lg transition-shadow duration-300">
                            
                            <!-- Icon + Title -->
                            <div class="flex items-center gap-1">
                                <div class="svg-icon w-10 h-10 sm:w-12 sm:h-12 text-[var(--primary)]">
                                    {!! $service->svg !!}
                                </div>
                                <h3 class="text-lg sm:text-xl font-semibold underline decoration-2 decoration-[var(--primary)] underline-offset-4">
                                    {{ $service->title }}
                                </h3>
                            </div>

                            <!-- Description -->
                            <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                                {!! $service->description !!}
                            </p>
                        </div>
                    @empty
                        <div class="col-span-full text-center text-gray-500">
                            No services found
                        </div>
                    @endforelse
                </div>
            @else
                <div class="text-center text-gray-500">No services found</div>
            @endif
        </section>
    </div>

    <!-- Skeleton Loader -->
    <div id="services-skeleton" class="absolute inset-0 w-full h-full bg-white z-10">
        @include('frontend.partials.about-services-skeleton')
    </div>
</div>




    {{-- ====================================================== --}}
    {{-- Final, Unified jQuery Script Block                   --}}
    {{-- ====================================================== --}}
    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
        <script>
            (function($) {
                // Wait for the entire page, including all assets, to be fully loaded
                $(window).on('load', function() {
                    const minimumLoaderTime = 1500; // 1 second for a good visible effect

                    setTimeout(function() {
                        // Fade out ALL skeleton overlays on the page
                        $('[id$="-skeleton"]').fadeOut(400);

                        // Initialize sliders and animations now that content is visible
                        initializeHeroSlider();
                        startCounters();
                    }, minimumLoaderTime);
                });

                function initializeHeroSlider() {
                    $('.hero-image-slider').slick({
                        dots: false,
                        arrows: false,
                        infinite: true,
                        speed: 500,
                        fade: true,
                        autoplay: true,
                        autoplaySpeed: 5000
                    });
                }

                function startCounters() {
                    function counter(id, start, end, duration) {
                        let obj = document.getElementById(id);
                        if (!obj) return;
                        let startTime = null;

                        function animate(timestamp) {
                            if (!startTime) startTime = timestamp;
                            const progress = Math.min((timestamp - startTime) / duration, 1);
                            const current = Math.floor(progress * (end - start) + start);
                            obj.textContent = current;
                            if (progress < 1) {
                                requestAnimationFrame(animate);
                            }
                        }
                        requestAnimationFrame(animate);
                    }
                    counter("years-of-services", 0, {{ $about->years_of_services ?? 10 }}, 2000);
                    counter("secure-percent", 0, {{ $about->secure_percent ?? 100 }}, 2000);
                    counter("positive-review", 0, {{ $about->postive_reviews_count ?? 200 }}, 2000);
                    counter("rider-count", 0, {{ $about->riders_count ?? 1000 }}, 2000);
                }
            })(jQuery);
        </script>
    @endpush

</x-frontend-layout>
