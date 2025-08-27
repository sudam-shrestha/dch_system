 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @forelse ($likedVehicles as $vehicle)
                            {{-- Re-use your vehicle card component --}}
                            <x-cards.car-card :vehicle="$vehicle" />
                            @empty
                            <div
                                class="lg:col-span-3 text-center py-16 px-6 bg-white rounded-lg shadow-md border-2 border-dashed">
                                <svg class="mx-auto h-16 w-16 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                                <h3 class="mt-4 text-xl font-medium text-gray-900">No Liked Vehicles</h3>
                                <p class="mt-1 text-sm text-gray-500">You haven't liked any vehicles yet. Start
                                    exploring!</p>
                                <div class="mt-6">
                                    <a href="{{ route('home') }}"
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary-dark">Browse
                                        Vehicles</a>
                                </div>
                            </div>
                            @endforelse
                        </div>
                         <div id="liked-vehicle-pagination" class="pagination flex justify-center text-sm my-8 mb-8" @if($likedVehicles->isEmpty()) style="display: none;" @endif>
                            @include('frontend.dashboard.partials.pagination', ['paginator' => $likedVehicles, 'type' => 'liked_vehicles'])
                        </div>