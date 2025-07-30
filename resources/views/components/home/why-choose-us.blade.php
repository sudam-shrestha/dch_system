<section class="py-5 lg:pb-[268px] bg-white selection:bg-[var(--primary)] selection:text-white  ">

    <div class="grid grid-cols-1 lg:grid-cols-3">

        <div class="flex justify-center lg:justify-start">
            <img src="{{ asset('images/front-car2.png') }}" alt="Taxi illustration">
        </div>


        <div class="px-4 text-center mt-8 lg:mt-[128px] lg:ml-5 xl:w-[437px]">
            <h2 class="font-bold text-3xl lg:text-[32px] leading-tight lg:leading-[55px]">
                Why <span class="text-primary">Choose</span> Us?
            </h2>
            <p class="text-sm font-normal text-[#585858] mt-2">
                We are dedicated to providing you with the best service,
                where customer satisfaction is our top priority.
            </p>
        </div>
    </div>


    <div class="mt-12 lg:mt-0 lg:relative ">


        <div
            class="grid grid-cols-1 md:grid-cols-2 gap-10 px-6 lg:px-[205px] lg:gap-y-3 lg:gap-x-7 lg:absolute lg:-top-[30px] lg:right-[100px]">

            <!-- Feature 1: 24 Hour Support -->
            <div class="flex items-start gap-4 lg:w-[452px] lg:pr-14">
                <div
                    class="flex-shrink-0 text-lg text-white flex items-center justify-center p-2 w-10 h-10 bg-primary rounded-md shadow-sm">
                    {{-- <svg class="block fill-white" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                    </svg> --}}
                    <i class="fa-solid fa-phone "></i>
                    {{-- <img src="{{ asset('icons/phone.png') }}" alt="phone-icon"> --}}
                </div>
                <div >
                    <h3 class="font-semibold text-lg text-[#000000]">24 Hour Support</h3>
                    <p class="text-sm text-gray-600 mt-1 whitespace-wrap ">
                        We are dedicated to providing you with the best service,
                        where customer satisfaction is our top priority.
                    </p>
                </div>
            </div>

            <!-- Feature 2: Affordable Fares -->
            <div class="flex items-start gap-4 lg:w-[452px] lg:h-[69px] lg:pl-10 ">
                <div
                    class="flex-shrink-0 flex items-center justify-center p-2 w-10 h-10 bg-primary rounded-md shadow-sm">
                    {{-- <svg class="block fill-white" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        fill="currentColor" class="bi bi-cash" viewBox="0 0 16 16">
                        <path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                        <path
                            d="M0 4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V6a2 2 0 0 1-2-2z" />
                    </svg> --}}
                    <i class="fa-solid fa-money-bill text-white text-lg"></i>
                    {{-- <img src="{{ asset('icons/cash.png') }}" alt="fares-icon"> --}}
                </div>
                <div>
                    <h3 class="font-semibold text-lg text-[#000000]">Affordable Fares</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        We are dedicated to providing you with the best service,
                        where customer satisfaction is our top priority.
                    </p>
                </div>
            </div>

            <!-- Feature 3: Verified Drivers -->
            <div class="flex items-start gap-4 lg:w-[452px] lg:pr-14">
                <div
                    class="flex-shrink-0 flex items-center justify-center p-2 w-10 h-10 bg-primary rounded-md shadow-sm">
                    <img src="{{ asset('icons/driver3.png') }}" alt="driver-icon">
                    {{-- <img src="{{ asset('icons/verified-driver.png') }}" alt="drivers-icon"> --}}
                </div>
                <div>
                    <h3 class="font-semibold text-lg text-[#000000]">Verified Drivers</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        We are dedicated to providing you with the best service,
                        where customer satisfaction is our top priority.
                    </p>
                </div>
            </div>

            <!-- Feature 4: Free Cancellation -->
            <div class="flex items-start gap-4 lg:w-[452px] lg:pl-10">
                <div
                    class="flex-shrink-0 flex items-center justify-center p-2 w-10 h-10 bg-primary rounded-md shadow-sm">
                    <i class="fa-solid fa-xmark text-lg text-white font-bold"></i>
                    {{-- <img src="{{ asset('icons/cross-sign.png') }}" alt="cancellation-icon"> --}}
                </div>
                <div>
                    <h3 class="font-semibold text-lg text-[#000000]">Free Cancellation</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        We are dedicated to providing you with the best service,
                        where customer satisfaction is our top priority.
                    </p>
                </div>
            </div>
        </div>


        <div
            class="flex justify-center mt-12 lg:mt-0 lg:justify-end lg:absolute lg:top-[45px] lg:right-0 overflow-x-hidden">
            <img class="max-w-full h-auto" src="{{ asset('images/front-car1.png') }}" alt="Car illustration">
        </div>

    </div>
</section>