<x-frontend-layout>

    <section class="mt-10 md:mt-[129px]    selection:bg-[var(--primary)] selection:text-white">
        <div class="hero-section grid md:grid-cols-2 gap-[24px] ">
            <div class="ml-16  order-last md:order-first flex justify-center flex-col">
                <p class="font-bold text-[32px] sm:text-[38px] md:text-[48px]  whitespace-wrap text-primary -mt-16  ">
                    About Us</p>
                <p class="mt-1 whitespace-wrap font-medium text-[18px] ">Driving Trust, Comfort, and Connection.</p>
                <p class="mb-4 whitespace-wrap font-regular mt-[32px] text-[14px] text-justify ">
                    At [Your Platform Name], we're on a mission to simplify how people find and hire trusted,
                    professional drivers. Whether you're a car owner looking for a reliable driver or a local traveler
                    in need of a ride with a skilled chauffeur, we've got you covered. Founded with a vision to empower
                    both drivers and customers, our platform connects verified drivers with individuals and businesses
                    for one-time, round trips, or daily travel needs.
                </p>

            </div>
            <div class="order-first md:order-last  ">
                <img class="w-full h-auto " src="{{ asset('images/header_car.png') }}" alt="{{ __('Hero Image') }}">
            </div>

        </div>
    </section>
    {{-- Our Vision --}}
    <section class="my-10  selection:bg-[var(--primary)] selection:text-white">
        <div class="gap-[30px]">
            <h2 class="text-[32px] font-medium text-center">Our Vision</h2>
            <p class="text-center whitespace-break-spaces">
                Our vision is to revolutionize the way people travel and connect with trusted drivers, enabling
                individuals and businesses to make informed decisions about their travel experiences.
            </p>
        </div>
        <div class="my-1 ">
            {{-- Box start --}}
            <div class="bg-[#E8F1FF]  py-[40px] gap-[24px]  grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 px-[80px] ">

                <div class="box px-[58px] py-[30px] gap-[10px]">
                    <div class="flex gap-1">
                        <h3 class="text-[48px] font-regular text-primary" id="years-of-services"> </h3>
                        <span class="text-[48px] font-regular text-primary">+</span>
                    </div>
                    <p class="font-normal text-[24px] text-primary whitespace-nowrap">Years of services</p>
                </div>
                <div class="box px-[58px] py-[30px] gap-[10px]">
                    <div class="flex gap-2">
                        <h3 class="text-[48px] font-regular text-primary" id="secure-percent"></h3>
                        <span class="text-[48px] font-regular text-primary">+</span>
                    </div>
                    <p class="font-normal text-[24px] text-primary whitespace-nowrap">Secure</p>
                </div>
                <div class="box px-[58px] py-[30px] gap-[10px]">
                    <div class="flex gap-2">
                        <h3 class="text-[48px] font-regular text-primary" id="postive-review"></h3>
                        <span class="text-[48px] font-regular text-primary">+</span>
                    </div>
                    <p class="font-normal text-[24px] text-primary whitespace-nowrap">Positive review</p>
                </div>
                <div class="box px-[58px] py-[30px] gap-[10px]">
                    <div class="flex gap-2">
                        <h3 class="text-[48px] font-regular text-primary" id="rider-count"></h3>
                        <span class="text-[48px] font-regular text-primary">+</span>
                    </div>
                    <p class="font-normal text-[24px] text-primary whitespace-nowrap">Riders</p>
                </div>
            </div>
        </div>
    </section>
    {{-- End Our Vision --}}
    {{-- CEO image --}}
    <section class="my-1 flex flex-col justify-center items-center selection:bg-[var(--primary)] selection:text-white">
        <div class="flex flex-col items-center gap-[50px] text-center mb-[30px]">
            <img src="{{ asset('images/CEO.png') }}" class="rounded-full w-[181px] h-[186px] object-contain"
                alt="CEO-img">

            <p class="font-normal text-[18px]">
                A word from our CEO - <span class="font-bold">John Doe</span>
            </p>
        </div>
        <div class="text-center flex justify-center whitespace-break-spaces">
            “Our Advanced solution improves efficiency while maintaining
            the highest quality standards.”
        </div>
    </section>
    {{-- CEO Image End --}}
    {{-- Meet Our Team --}}
    <section
        class="my-1  flex flex-col justify-center py-[40px] px-[80px] items-center selection:bg-[var(--primary)] selection:text-white">
        <h3 class="text-[32px]  font-medium mt-[40px]">Meet Our Team</h3>
        <div class="w-full grid grid-col-1 md:grid-cols-2 lg:grid-cols-3 gap-[40px] mt-[40px]">
            {{-- Team member --}}
            <div class="team-member flex flex-col items-center">
                <div class="mb-1">
                    <img src="{{ asset('images/team-member.png') }}"
                        class="rounded-full w-[181px] h-[186px] object-contain" alt="CEO-img">
                </div>
                <p class=" flex flex-col py-[10px] px-[10px] text-[12px] text-center">
                    <span class=" block font-medium text-[20px]">Amit Pandey</span>
                    <span class=" block font-normal">Chairman, Founder</span>
                </p>
            </div>
            {{-- End Team member --}}
            {{-- Team member --}}
            <div class="team-member flex flex-col items-center">
                <div class="mb-1">
                    <img src="{{ asset('images/team-member.png') }}"
                        class="rounded-full w-[181px] h-[186px] object-contain" alt="CEO-img">
                </div>
                <p class=" flex flex-col py-[10px] px-[10px] text-[12px] text-center">
                    <span class=" block font-medium text-[20px]">Amit Pandey</span>
                    <span class=" block font-normal">Chairman, Founder</span>
                </p>
            </div>
            {{-- End Team member --}}
            {{-- Team member --}}
            <div class="team-member flex flex-col items-center">
                <div class="mb-1">
                    <img src="{{ asset('images/team-member.png') }}"
                        class="rounded-full w-[181px] h-[186px] object-contain" alt="CEO-img">
                </div>
                <p class=" flex flex-col py-[10px] px-[10px] text-[12px] text-center">
                    <span class=" block font-medium text-[20px]">Amit Pandey</span>
                    <span class=" block font-normal">Chairman, Founder</span>
                </p>
            </div>
            {{-- End Team member --}}
            {{-- Team member --}}
            <div class="team-member flex flex-col items-center">
                <div class="mb-1">
                    <img src="{{ asset('images/team-member.png') }}"
                        class="rounded-full w-[181px] h-[186px] object-contain" alt="CEO-img">
                </div>
                <p class=" flex flex-col py-[10px] px-[10px] text-[12px] text-center">
                    <span class=" block font-medium text-[20px]">Amit Pandey</span>
                    <span class=" block font-normal">Chairman, Founder</span>
                </p>
            </div>
            {{-- End Team member --}}
        </div>

    </section>
    {{-- End Meet Our Team --}}
    {{-- Services --}}
    <section
        class="my-1  flex flex-col justify-center py-[40px] px-[80px] items-center selection:bg-[var(--primary)] selection:text-white mb-[80px]">
        <h3 class="text-[32px]  font-medium mt-[40px]">Our services</h3>
        <div class="w-full grid grid-col-1  lg:grid-cols-2 gap-[24px] mt-[40px]">
            <div class=" flex flex-col items-start gap-[20px] flex-wrap">
                <div class="flex gap-[10px] items-center justify-start">
                    <div>
                        <img src="{{ asset('images/material-symbols_verified.png') }}" alt="material-symbols_verified">
                    </div>
                    <h3 class="font-medium text-[24px] border-b-2 border-spacing-1 border-[#000000]  leading-tight pb-0 cursor-pointer">Verified Drivers</h3>
                </div>
                <div class="flex gap-[10px] items-center justify-start">
                    <p class="text-justify">
                        Every driver is background-checked, rated, and reviewed. Success is built on consistent effort. Learning never stops in a changing world. Creative thinking opens new possibilities. Great design balances form and function. Each project teaches valuable lessons. Time moves differently when you're fully engaged.
                    </p>
                </div>
            </div>
             <div class=" flex flex-col items-start gap-[20px]">
                <div class="flex gap-[10px] items-center justify-start">
                    <div>
                        <img src="{{ asset('images/stash_location.png') }}" alt="stash_location">
                    </div>
                    <h3 class="font-medium text-[24px] border-b-2 border-spacing-1 border-[#000000]  leading-tight pb-0 cursor-pointer">Smart Matching</h3>
                </div>
                <div class="flex gap-[10px] items-center justify-start">
                    <p class="text-justify">
                        Find drivers based on availability, location, language, and vehicle type. Success is built on consistent effort. Learning never stops in a changing world. Creative thinking opens new possibilities. Great design balances form and function. Each project teaches valuable lessons. 
                    </p>
                </div>
            </div>
            <div class=" flex flex-col items-start gap-[20px]">
                <div class="flex gap-[10px] items-center justify-start">
                    <div>
                        <img src="{{ asset('images/mdi_user-multiple-add.png') }}" alt="mdi_user-multiple">
                    </div>
                    <h3 class="font-medium text-[24px] border-b-2 border-spacing-1 border-[#000000]  leading-tight pb-0 cursor-pointer">Multiple User Type</h3>
                </div>
                <div class="flex gap-[10px] items-center justify-start">
                    <p class="text-justify">
                        We serve local customers, car owners, and business travelers. Success is built on consistent effort. Learning never stops in a changing world. Creative thinking opens new possibilities. Great design balances form and function. Each project teaches valuable lessons. Time moves differently when you're fully engaged.
                    </p>
                </div>
            </div>
           
            <div class=" flex flex-col items-start gap-[20px]">
                <div class="flex gap-[10px] items-center justify-start">
                    <div>
                        <img src="{{ asset('images/mingcute_time-line.png') }}" alt="mingcute_time-line">
                    </div>
                    <h3 class="font-medium text-[24px] border-b-2 border-spacing-1 border-[#000000]  leading-tight pb-0 cursor-pointer">24/7 Support</h3>
                </div>
                <div class="flex gap-[10px] items-center justify-start">
                    <p class="text-justify">
                        Every driver is background-checked, rated, and reviewed. Success is built on consistent effort. Learning never stops in a changing world. Creative thinking opens new possibilities. Great design balances form and function. Each project teaches valuable lessons. Time moves differently when you're fully engaged.
                    </p>
                </div>
            </div>

        </div>

    </section>
    {{-- End services --}}
</x-frontend-layout>