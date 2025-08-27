
   @props(['home_page'])
   <!-- Hero Section -->
    <section class="mt-10  md:mt-[100px] selection:bg-[var(--primary)] selection:text-white">
        <!-- Skeleton Loader -->
        @include('frontend.partials.hero-skeleton')
        <!-- Content -->
        <div class="hero-section grid md:grid-cols-2 items-center pb-5" id="hero-content" style="display: none;">
            <div class="ml-4 md:ml-16 order-last md:order-first flex justify-center flex-col ">
                <p class="font-bold text-gray-800 text-[32px] sm:text-[38px] md:text-[48px] whitespace-wrap">
                    {!! $home_page->hero_title ?? 'Find <span class="text-primary">Cars, Drivers and Passenger</span> at same place' !!}
                </p>
                <p class="mt-4 whitespace-wrap font-normal text-[18px]">
                    {!! $home_page->hero_description ?? 'We offer wide range of cars and drivers that suits your needs.' !!}
                </p>
                <div class="text-white py-10 flex flex-row gap-2">
                    @auth
                        <x-main-button href="{{ route('drivers.index') }}" class="!h-[47px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-vcard" viewBox="0 0 16 16">
                                <path d="M5 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4m4-2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5M9 8a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 9 8m1 2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5" />
                                <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM1 4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H8.96q.04-.245.04-.5C9 10.567 7.21 9 5 9c-2.086 0-3.8 1.398-3.984 3.181A1 1 0 0 1 1 12z" />
                            </svg>
                            <h3 class="font-semibold">Find a Driver</h3>
                        </x-main-button>
                        <x-main-button href="{{ route('cars.index') }}" class="!h-[47px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-car-front-fill" viewBox="0 0 16 16">
                                <path d="M2.52 3.515A2.5 2.5 0 0 1 4.82 2h6.362c1 0 1.904.596 2.298 1.515l.792 1.848c.075.175.21.319.38.404.5.25.855.715.965 1.262l.335 1.679q.05.242.049.49v.413c0 .814-.39 1.543-1 1.997V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.338c-1.292.048-2.745.088-4 .088s-2.708-.04-4-.088V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.892c-.61-.454-1-1.183-1-1.997v-.413a2.5 2.5 0 0 1 .049-.49l.335-1.68c.11-.546.465-1.012.964-1.261a.8.8 0 0 0 .381-.404l.792-1.848ZM3 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2m10 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2M6 8a1 1 0 0 0 0 2h4a1 1 0 1 0 0-2zM2.906 5.189a.51.51 0 0 0 .497.731c.91-.073 3.35-.17 4.597-.17s3.688.097 4.597.17a.51.51 0 0 0 .497-.731l-.956-1.913A.5.5 0 0 0 11.691 3H4.309a.5.5 0 0 0-.447.276L2.906 5.19Z" />
                            </svg>
                            <h3 class="font-semibold">Find a Car</h3>
                        </x-main-button>
                    @else
                        <x-main-button href="{{ route('register') }}" class="!h-[47px] !gap-2">
                            <h3 class="font-semibold">Get Started</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708" />
                            </svg>
                        </x-main-button>
                    @endauth
                </div>
            </div>
           {{-- MODIFIED PART START --}}
        <div class="order-first md:order-last -mt-10 overflow-hidden">
            <div class="hero-image-slider w-full max-w-full m-0 relative">
                @if(is_array($home_page?->hero_images) && count($home_page->hero_images) > 0)
                    @foreach($home_page->hero_images as $key => $image)
                        <div class="slide relative w-full aspect-[3/2] overflow-hidden">
                            <img class="w-full h-full object-cover"
                                 src="{{ Storage::url($image) }}"
                                 alt="Hero Image {{ $key + 1 }}"
                                 onerror="this.src='{{ asset('images/header_car.png') }}'">
                        </div>
                    @endforeach
                @else
                    <div class="slide relative w-full aspect-[3/2] overflow-hidden">
                        <img class="w-full h-full object-cover"
                             src="{{ asset('images/header_car.png') }}"
                             alt="My-Hero Image">
                    </div>
                @endif
            </div>
        </div>

        </div>
    </section>
 
