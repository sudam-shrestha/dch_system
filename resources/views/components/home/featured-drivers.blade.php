 <section class="bg-gray-100 container py-10 selection:bg-[var(--primary)] selection:text-white">
        <div>
            <div class="py-6 flex flex-col justify-center text-center">
                <p class="text-[32px]  gap-2  font-bold">Featured <span class="text-primary">
                        Drivers </span> </p>
                <p class=" text-[18px]   lg:ml-114">Book your ride with our best driver of your choice</p>
            </div>
        </div>

        <div class="  grid md:grid-cols-2 lg:grid-cols-3 gap-4 ">
            <x-cards.driver-card />
            <x-cards.driver-card />
            <x-cards.driver-card />
            <x-cards.driver-card />
            <x-cards.driver-card />
            <x-cards.driver-card />

        </div>
        <div class="flex justify-center pt-8 rounded-lg text-white text-center">
           <x-main-button class="!font-semibold" >View all Drivers</x-main-button>

        </div>
    </section>