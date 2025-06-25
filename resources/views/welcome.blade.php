<x-frontend-layout>

    <section class="mt-[129px]">
        <div class="hero-section grid md:grid-cols-2">
            <div class="container">
                <p class="font-bold text-[48px]">Find <span class="text-[#0261FF]">Cars,Drivers and
                        Passenger</span> at same place</p>
                <p class="mt-4">We offer wide range of cars and drivers that suits your needs. </p>
                <p class="mb-4">Best fit for weekends , business ends or eventure</p>
                <div class="text-white">
                    <a href="" class="bg-[#0261FF] px-6 py-2 rounded">Fina a Driver</a>
                    <a href="" class="bg-[#0261FF] px-6 py-2 rounded">Fina a Car</a>
                </div>
            </div>
            <div>
                <img class="w-full" src="{{ asset('images/header_car.png') }}" alt="">
            </div>

        </div>
    </section>



    {{-- Features Rides Start --}}
    <section class="container">
        <div>
            <div class="py-6">
                <p class="text-[32px] flex gap-2 justify-center font-bold">Featured <span class="text-[#0261FF] ]">
                        Rides </span> </p>
                <p class=" text-[18px] flex lg:ml-114">Top Rated vehicles for your travel and adventure</p>
            </div>
        </div>

        <div class="  grid lg:grid-cols-3 gap-4 px-10">
          <x-cards.car-card />
          <x-cards.car-card />
          <x-cards.car-card />
          <x-cards.car-card />
          <x-cards.car-card />
          <x-cards.car-card />
            
            {{-- <div class="">
                <div><img src="{{ asset('images/image.png') }}" alt=""></div>
                <div class="flex justify-between px-2">
                    <p>Toyato Camry</p>
                    <a href="#" class="bg-[#0BBB2B] p-[5px] rounded-md text-white">Available</a>
                </div>
                <div class="flex gap-2 text-[#F6A926]"> <i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i>
                    <p class="text-black">5.0 (180 trips)</p>
                </div>
                <div class="flex  gap-2">
                    <div><i class="fa-brands fa-hashnode"></i></div>
                    <p>Auto Transmission</p>
                </div>
                <div class="flex gap-2">
                    <div><i class="fa-solid fa-temperature-full"></i></div>
                    <p>Ithari, Dharan, Biratnagar, Damak</p>
                </div>
            </div>

            <div class="">
                <div><img src="{{ asset('images/image.png') }}" alt=""></div>
                <div class="flex justify-between px-2">
                    <p>Toyato Camry</p>
                    <a href="#" class="bg-[#0BBB2B] p-[5px] rounded-[5px] text-white">Available</a>
                </div>
                <div class="flex gap-2 text-[#F6A926]"> <i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i>
                    <p class="text-black">5.0 (180 trips)</p>
                </div>
                <div class="flex  gap-2">
                    <div><i class="fa-brands fa-hashnode"></i></div>
                    <p>Auto Transmission</p>
                </div>
                <div class="flex gap-2">
                    <div><i class="fa-solid fa-temperature-full"></i></div>
                    <p>Ithari, Dharan, Biratnagar, Damak</p>
                </div>
            </div>
            <div class="">
                <div><img src="{{ asset('images/image.png') }}" alt=""></div>
                <div class="flex justify-between px-2">
                    <p>Toyato Camry</p>
                    <a href="#" class="bg-[#0BBB2B] p-[5px] rounded-[5px] text-white">Available</a>
                </div>
                <div class="flex gap-2 text-[#F6A926]"> <i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i>
                    <p class="text-black">5.0 (180 trips)</p>
                </div>
                <div class="flex  gap-2">
                    <div><i class="fa-brands fa-hashnode"></i></div>
                    <p>Auto Transmission</p>
                </div>
                <div class="flex gap-2">
                    <div><i class="fa-solid fa-temperature-full"></i></div>
                    <p>Ithari, Dharan, Biratnagar, Damak</p>
                </div>
            </div>
            <div class="">
                <div><img src="{{ asset('images/image.png') }}" alt=""></div>
                <div class="flex justify-between px-2">
                    <p>Toyato Camry</p>
                    <a href="#" class="bg-[#0BBB2B] p-[5px] rounded-[5px] text-white">Available</a>
                </div>
                <div class="flex gap-2 text-[#F6A926]"> <i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i>
                    <p class="text-black">5.0 (180 trips)</p>
                </div>
                <div class="flex  gap-2">
                    <div><i class="fa-brands fa-hashnode"></i></div>
                    <p>Auto Transmission</p>
                </div>
                <div class="flex gap-2">
                    <div><i class="fa-solid fa-temperature-full"></i></div>
                    <p>Ithari, Dharan, Biratnagar, Damak</p>
                </div>
            </div>
            <div class="">
                <div><img src="{{ asset('images/image.png') }}" alt=""></div>
                <div class="flex  justify-between px-2">
                    <p>Toyato Camry</p>
                    <a href="#" class="bg-[#0BBB2B] p-[5px] rounded-[5px] text-white">Available</a>
                </div>
                <div class="flex gap-2 text-[#F6A926]"> <i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i>
                    <p class="text-black">5.0 (180 trips)</p>
                </div>
                <div class="flex  gap-2">
                    <div><i class="fa-brands fa-hashnode"></i></div>
                    <p>Auto Transmission</p>
                </div>
                <div class="flex gap-2">
                    <div><i class="fa-solid fa-temperature-full"></i></div>
                    <p>Ithari, Dharan, Biratnagar, Damak</p>
                </div>
            </div>
            <div class="">
                <div><img src="{{ asset('images/image.png') }}" alt=""></div>
                <div class="flex justify-between px-2">
                    <p>Toyato Camry</p>
                    <a href="#" class="bg-[#0BBB2B] p-[5px] rounded-[5px] text-white">Available</a>
                </div>
                <div class="flex gap-2 text-[#F6A926]"> <i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    <p class="text-black">5.0 (180 trips)</p>
                </div>
                <div class="flex  gap-2">
                    <div><i class="fa-brands fa-hashnode"></i></div>
                    <p>Auto Transmission</p>
                </div>
                <div class="flex gap-2">
                    <div><i class="fa-solid fa-temperature-full"></i></div>
                    <p>Ithari, Dharan, Biratnagar, Damak</p>
                </div>
            </div> --}}

        </div>
        <div class="flex justify-center py-4">
            <a href="#" class="bg-[#0261FF] px-6 py-2 rounded">View all rides</a>

        </div>
    </section>
    {{-- Features Rides End --}}
    <x-why-choose-us> </x-why-choose-us>
    {{-- Why choose Us start --}}

    <section>
        <div>

        </div>
    </section>
    {{-- Why choose Us End --}}


</x-frontend-layout>
