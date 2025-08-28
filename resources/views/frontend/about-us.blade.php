<x-frontend-layout>


    {{-- ====================================================== --}}
    {{-- Block 1: Hero Section                                  --}}
    {{-- ====================================================== --}}
    <div class="relative ml-5 md:ml-9">
        {{-- Real Content --}}
        <div id="hero-content">
            <section class="mt-10 md:mt-[50px] selection:bg-[var(--primary)] selection:text-white">
                <div class="hero-section grid md:grid-cols-2 items-center pb-5">
                    <div class="ml-4 md:ml-16 order-last md:order-first flex justify-center flex-col">
                        <p class="font-bold text-gray-800 text-[32px] sm:text-[38px] md:text-[48px] whitespace-wrap text-primary">
                            {!! $about->hero_title ?? 'About Us' !!}
                        </p>
                        <p class="mt-4 whitespace-wrap font-normal text-[18px]">
                            {!! $about->hero_description ?? 'We offer a wide range or cars and drivers that suits your needs. Best fit for weekend, business trip or adventure.' !!}
                        </p>
                        <div class="text-white py-10 flex flex-row gap-2">
                            @auth
                                {{-- Your Auth Buttons --}}
                            @else
                                <x-main-button href="{{ route('register') }}" class="!h-[47px] !gap-2">
                                    <h3 class="font-semibold">Get Started</h3>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708" /></svg>
                                </x-main-button>
                            @endauth
                        </div>
                    </div>
                    <div class="order-first md:order-last overflow-hidden px-4 md:px-0">
                        <div class="hero-image-slider">
                            @if(is_array($about?->images) && count($about->images) > 0)
                                @foreach($about->images as $key => $image)
                                <div class="slide"><img class="w-full h-auto object-cover" src="{{ Storage::url($image) }}" alt="Hero Image {{ $key + 1 }}" onerror="this.src='{{ asset('images/header_car.png') }}'"></div>
                                @endforeach
                            @elseif($about?->image)
                                  <div class="slide"><img class="w-full h-auto object-cover" src="{{ Storage::url($about->image) }}" alt="Hero Image 1" onerror="this.src='{{ Storage::url($about->image) }}'"></div>
                            @else
                                <div class="slide"><img class="w-full h-auto object-cover" src="{{ asset('images/header_car.png') }}" alt="Hero Image"></div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        </div>
        {{-- Skeleton Overlay --}}
        <div id="hero-skeleton" class="absolute top-0 left-0 w-full h-full bg-white z-10">
            @include('frontend.partials.hero-skeleton')
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- Block 2: Our Vision Section                          --}}
    {{-- ====================================================== --}}
    <div class="relative">
        {{-- Real Content --}}
        <div id="our-vision-content">
            <section class="my-10 selection:bg-[var(--primary)] selection:text-white">
                <div class="gap-[30px] mb-6">
                    <h2 class="text-[32px] font-medium text-center">Our Vision</h2>
                    <p class="text-center  text-[18px] my-2">
                       <div class="max-w-4xl mx-auto prose prose-lg text-center">
    {!! $about->vision_description ?? 'Our vision is to revolutionize the way people travel...' !!}
</div>
                    </p>
                </div>
                <div class="my-1">
                    <div class="bg-[var(--light-primary)] py-[40px] gap-[24px] grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 px-[80px]">
                        <div class="box px-[58px] py-[30px] gap-[10px]"><div class="flex gap-1"><h3 class="text-[48px] font-regular text-primary" id="years-of-services"></h3><span class="text-[48px] font-regular text-primary">+</span></div><p class="font-normal text-[24px] text-primary whitespace-nowrap">Years of services</p></div>
                        <div class="box px-[58px] py-[30px] gap-[10px]"><div class="flex gap-2"><h3 class="text-[48px] font-regular text-primary" id="secure-percent"></h3><span class="text-[48px] font-regular text-primary">+</span></div><p class="font-normal text-[24px] text-primary whitespace-nowrap">Secure</p></div>
                        <div class="box px-[58px] py-[30px] gap-[10px]"><div class="flex gap-2"><h3 class="text-[48px] font-regular text-primary" id="postive-review"></h3><span class="text-[48px] font-regular text-primary">+</span></div><p class="font-normal text-[24px] text-primary whitespace-nowrap">Positive review</p></div>
                        <div class="box px-[58px] py-[30px] gap-[10px]"><div class="flex gap-2"><h3 class="text-[48px] font-regular text-primary" id="rider-count"></h3><span class="text-[48px] font-regular text-primary">+</span></div><p class="font-normal text-[24px] text-primary whitespace-nowrap">Riders</p></div>
                    </div>
                </div>
            </section>
        </div>
        {{-- Skeleton Overlay --}}
        <div id="our-vision-skeleton" class="absolute top-0 left-0 w-full h-full bg-white z-10">
            @include('frontend.partials.about-vision-skeleton')
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- Block 3: CEO & Team Section                          --}}
    {{-- ====================================================== --}}
    <div class="relative">
        {{-- Real Content (Contains both CEO and Team sections) --}}
        <div id="team-content">
            <section class="my-1 flex flex-col justify-center items-center selection:bg-[var(--primary)] selection:text-white">
                <div class="flex flex-col items-center gap-[50px] text-center mb-[30px]">
                   @if($about && $about->CEO_image)
                     <img src="{{ Storage::url($about->CEO_image) }}" class="rounded-full w-[181px] h-[186px] object-contain" alt="CEO-img">
                    @else
                    <img src="{{ asset('images/CEO.png') }}" class="rounded-full w-[181px] h-[186px] object-contain" alt="CEO-img">
                   @endif
                    <p class="font-normal text-[18px]">{{ $about->CEO_title ?? 'A word from our CEO' }} - <span class="font-bold">{{ $about->CEO_name ?? 'John Doe' }}</span></p>
                </div>
                <div class="text-center flex justify-center items-center whitespace-nowrap">
                   <div class="max-w-4xl mx-auto prose prose-lg text-center gap-2">
                        @if($about && $about->CEO_quotes && is_array($about->CEO_quotes))
                            @foreach($about->CEO_quotes as $quote)
                                <p>"{!! nl2br(e($quote)) !!}"</p>
                            @endforeach
                        @else
                            <p>Lorem ipsum dolor sit amet consectetur adipiscing elit...</p>
                        @endif
                    </div>
                </div>
            </section>
            <section class="my-1 flex flex-col justify-center py-[40px] px-[80px] items-center selection:bg-[var(--primary)] selection:text-white">
                <h3 class="text-[32px] font-medium mt-[40px]">Meet Our Team</h3>
                @if($about && $about->teamMembers)
                <div class="w-full grid grid-col-1 md:grid-cols-2 lg:grid-cols-3 gap-[40px] mt-[40px]">
                    @forelse($about->teamMembers as $key => $teamMember)
                    <div class="team-member flex flex-col items-center">
                        <div class="mb-1"><img src="{{ Storage::url($teamMember->image) }}" class="rounded-full w-[181px] h-[186px] object-cover" alt="CEO-img-{{ $key }}"></div>
                        <p class="flex flex-col py-[10px] px-[10px] text-[12px] text-center"><span class="block font-medium text-[20px]">{{ $teamMember->name }}</span><span class="block font-normal">{{ $teamMember->position }}</span></p>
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
        {{-- Skeleton Overlay --}}
        <div id="team-skeleton" class="absolute top-0 left-0 w-full h-full bg-white z-10">
            @include('frontend.partials.about-team-skeleton')
        </div>
    </div>
    
    {{-- ====================================================== --}}
    {{-- Block 4: Our Services Section                        --}}
    {{-- ====================================================== --}}
    <div class="relative">
        {{-- Real Content --}}
        <div id="services-content">
            <section class="my-1 flex flex-col justify-center py-[40px] px-[80px] items-center selection:bg-[var(--primary)] selection:text-white mb-[80px]">
                <h3 class="text-[32px] font-medium mt-[40px]">Our services</h3>
                @if($about && $about->services)
                <div class="w-full grid grid-col-1 lg:grid-cols-2 gap-[24px] mt-[40px]">
                    @forelse($about->services as $key => $service)
                    <div class="flex flex-col items-start gap-[20px] flex-wrap">
                        <div class="flex gap-[10px] items-center justify-start">
                            <div class="text-primary svg-icon">{!! $service->svg !!}</div>
                            <h3 class="font-medium text-[24px] border-b-2 border-spacing-1 border-[#000000] leading-tight pb-0 cursor-pointer">{{ $service->title }}</h3>
                        </div>
                        <div class="flex gap-[10px] items-center justify-start"><p class="text-justify">{!! $service->description !!}</p></div>
                    </div>
                    @empty
                    <div class="col-span-full text-center">No services found</div>
                    @endforelse
                </div>
                @else
                <div class="text-center">No services found</div>
                @endif
            </section>
        </div>
        {{-- Skeleton Overlay --}}
        <div id="services-skeleton" class="absolute top-0 left-0 w-full h-full bg-white z-10">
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
                        dots: false, arrows: false, infinite: true, speed: 500,
                        fade: true, autoplay: true, autoplaySpeed: 5000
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
                    counter("postive-review", 0, {{ $about->postive_reviews_count ?? 200 }}, 2000);
                    counter("rider-count", 0, {{ $about->riders_count ?? 1000 }}, 2000);
                }
            })(jQuery);
        </script>
    @endpush

</x-frontend-layout>