    <section class="my-10 bg-gray-100 selection:bg-[var(--primary)] selection:text-white">
        <div>
            <div class="py-6 flex flex-col justify-center text-center">
                <p class="text-[32px]  gap-2  font-bold">Featured <span class="text-primary">
                        Rides </span> </p>
                <p class=" text-[18px]   lg:ml-114">Top Rated vehicles for your travel and adventure</p>
            </div>
        </div>

        <div class=" container grid md:grid-cols-2 lg:grid-cols-3 gap-4 px-10">
            <x-cards.car-card />
            <x-cards.car-card />
            <x-cards.car-card />
            <x-cards.car-card />
            <x-cards.car-card />
            <x-cards.car-card />

        </div>
        <div class="flex justify-center pt-8 rounded-lg text-white text-center">
            <x-main-button class="!font-semibold" >View all Rides</x-main-button>

        </div>
    </section>