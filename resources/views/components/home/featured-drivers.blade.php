 @props(['featured_drivers'])
 <section class="bg-gray-50 container py-10 selection:bg-[var(--primary)] selection:text-white">
        <div>
            <div class="py-6 flex flex-col justify-center text-center">
                <p class="text-[32px] gap-2 font-bold">Featured <span class="text-primary">Drivers</span></p>
                <p class="text-[18px] lg:ml-114">Book your ride with our best driver of your choice</p>
            </div>
        </div>

        <div>
            <!-- Skeleton Loader -->
            @include('frontend.partials.driver-list-skeleton')
            <!-- Content -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 text-center" id="featured-drivers-content" style="display: none;">
                @forelse($featured_drivers as $key => $driver)
                    <x-cards.driver-card :driver="$driver" />
                @empty
                    <div class="col-span-full my-24">
                        <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No drivers found</div>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="flex justify-center pt-8 rounded-lg text-white text-center {{ $featured_drivers->count() == 0 ? 'hidden' : '' }}">
            <x-main-button  href="{{route('drivers.index')}}" class="!font-semibold">View all Drivers</x-main-button>
        </div>
    </section>
