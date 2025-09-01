@props(['featured_rides'])
<section class="my-10 bg-gray-50 selection:bg-[var(--primary)] selection:text-white">
        <div>
            <div class="py-6 flex flex-col justify-center text-center">
                <p class="text-[32px] gap-2 font-bold">Featured <span class="text-primary">Rides</span></p>
                <p class="text-[18px] lg:ml-114">Top Rated vehicles for your travel and adventure</p>
            </div>
        </div>

        <div class="container">
            <!-- Skeleton Loader -->
            @include('frontend.partials.car-list-skeleton')
            <!-- Content -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 text-center gap-4" id="featured-rides-content" style="display: none;">
                @forelse($featured_rides as $key => $vehicle)
                    <x-cards.car-card :vehicle="$vehicle" />
                @empty
                    <div class="col-span-full my-24">
                        <p class="text-center text-3xl font-bold">No rides found</p>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="flex justify-center pt-8 rounded-lg text-white text-center {{ $featured_rides->count() == 0 ? 'hidden' : '' }}">
            <x-main-button href="{{route('cars.index')}}" class="!font-semibold">View all Rides</x-main-button>
        </div>
    </section>
