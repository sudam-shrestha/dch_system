<x-frontend-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-4 px-4 sm:px-0">My Bookings</h1>

            <!-- Session Messages -->
            @if(session('success'))
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                <p>{{ session('success') }}</p>
            </div>
            @endif
            @if(session('error'))
            <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                <p>{{ session('error') }}</p>
            </div>
            @endif

            <!-- Alpine.js Tab Component with State Logic -->
            <div x-data="{ 
                    activeTab: sessionStorage.getItem('dashboardActiveTab') || 'vehicle',
                    setActiveTab(tab) {
                        this.activeTab = tab;
                        sessionStorage.setItem('dashboardActiveTab', tab);
                    }
                 }" class="w-full">

                <!-- Tab Headers -->
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-6" aria-label="Tabs">
                        <button @click="setActiveTab('vehicle')"
                            :class="{ 'border-primary text-primary': activeTab === 'vehicle', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'vehicle' }"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-lg transition-colors">
                            Vehicle Bookings
                        </button>
                        <button @click="setActiveTab('driver')"
                            :class="{ 'border-primary text-primary': activeTab === 'driver', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'driver' }"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-lg transition-colors">
                            Driver Bookings
                        </button>

                        <button @click="setActiveTab('liked')"
                            :class="{ 'border-primary text-primary': activeTab === 'liked', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'liked' }"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-lg transition-colors">
                            Liked Vehicles
                        </button>

                        <button @click="setActiveTab('liked_driver')"
                            :class="{ 'border-primary text-primary': activeTab === 'liked_driver', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'liked_driver' }"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-lg transition-colors">
                            Liked Drivers
                        </button>
                    </nav>
                </div>

                <!-- Tab Content Panels -->
                <div class="mt-6">
                    <!-- Vehicle Bookings Panel -->
                    <div x-show="activeTab === 'vehicle'" x-cloak>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            @forelse ($carBookings as $booking)
                            <div
                                class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 flex flex-col">
                                <div class="p-5 flex-grow">
                                    <div class="flex justify-between items-start gap-3">
                                        <div>
                                            <p class="text-sm font-medium text-gray-600">{{ $booking->from }} → {{
                                                $booking->to }}</p>
                                            <h3 class="text-lg font-bold text-gray-800 leading-tight">{{
                                                $booking->vehicle->name ?? 'Trip' }}</h3>
                                        </div>
                                        <span
                                            class="flex-shrink-0 text-xs font-bold py-1 px-2.5 rounded-full capitalize @switch($booking->status) @case('pending') bg-yellow-100 text-yellow-800 @break @case('booked') bg-green-100 text-green-600 @break @case('completed') bg-green-100 text-green-800 @break @case('cancelled') bg-red-100 text-red-800 @break @case('rejected') bg-red-100 text-red-800 @break @default bg-gray-100 text-gray-800 @endswitch">{{
                                            $booking->status }}</span>
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div class="flex items-center gap-3"><span
                                                    class="text-primary flex-shrink-0"><svg
                                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                                            clip-rule="evenodd" />
                                                    </svg></span>
                                                <div>
                                                    <p class="text-xs text-gray-500">Date</p>
                                                    <p class="font-semibold text-gray-800">{{
                                                        \Carbon\Carbon::parse($booking->date)->format('D, M j, Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3"><span
                                                    class="text-primary flex-shrink-0"><svg
                                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.414-1.415L11 9.586V6z"
                                                            clip-rule="evenodd" />
                                                    </svg></span>
                                                <div>
                                                    <p class="text-xs text-gray-500">Time</p>
                                                    <p class="font-semibold text-gray-800">{{
                                                        \Carbon\Carbon::parse($booking->departure_time)->format('h:i A')
                                                        }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="my-4 border-t border-dashed border-gray-200"></div>
                                        <div class="space-y-3">
                                            <div class="flex items-center gap-3"><span
                                                    class="text-primary flex-shrink-0"><svg
                                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path
                                                            d="M9 6a3 3 0 11-6 0 3 3 0 016 0zm-1.559 5.775a4.002 4.002 0 01-2.882 0c-1.346-.92-3.559-2.583-3.559-4.552 0-2.376 1.948-4.225 4.5-4.225s4.5 1.85 4.5 4.225c0 1.969-2.213 3.632-3.559 4.552zM15.441 11.775a4.002 4.002 0 01-2.882 0c-1.346-.92-3.559-2.583-3.559-4.552 0-2.376 1.948-4.225 4.5-4.225s4.5 1.85 4.5 4.225c0 1.969-2.213 3.632-3.559 4.552z" />
                                                    </svg></span><span class="text-sm text-gray-600">{{
                                                    $booking->passenger_count }} Passengers</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-5 py-3 flex justify-between items-center">
                                    <div class="text-lg font-bold text-gray-700">Amount. ${{
                                        number_format($booking->final_amount ?? '0', 2) }}</div>
                                    @if(in_array($booking->status, ['pending', 'booked' ,'rejected']))
                                    <form id="cancel-car-form-{{ $booking->id }}" method="POST"
                                        action="{{ route('car-booking.cancel', $booking->id) }}">@csrf<button
                                            type="button"
                                            @click.prevent="$dispatch('open-confirm-modal', { formId: 'cancel-car-form-{{ $booking->id }}', title: 'Cancel Vehicle Booking', message: 'Are you sure you want to cancel this booking?' })"
                                            class="text-sm font-medium text-red-600 hover:text-red-800 transition-colors">Cancel
                                            Booking</button></form>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div
                                class="lg:col-span-2 text-center py-16 px-6 bg-white rounded-lg shadow-md border-2 border-dashed">
                                <svg class="mx-auto h-16 w-16 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <h3 class="mt-4 text-xl font-medium text-gray-900">No Vehicle Bookings</h3>
                                <p class="mt-1 text-sm text-gray-500">You haven't booked any vehicles yet. Let's find
                                    one!</p>
                                <div class="mt-6"><a href="{{ route('home') }}"
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary-dark">Browse
                                        Vehicles</a></div>
                            </div>
                            @endforelse
                        </div>
                        <div class="mt-5">
                            {{ $carBookings->links() }}
                        </div>
                    </div>

                    <!-- Driver Bookings Panel -->
                    <div x-show="activeTab === 'driver'" x-cloak>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            @forelse ($driverBookings as $booking)
                            <div
                                class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 flex flex-col">
                                <div class="p-5 flex-grow">
                                    <div class="flex justify-between items-start gap-3">
                                        <div>
                                            <p class="text-sm font-medium text-gray-600">{{ str_replace('-', ' ',
                                                \Illuminate\Support\Str::title($booking->booking_type)) }}</p>
                                            <h3 class="text-lg font-bold text-gray-800 leading-tight">Trip with {{
                                                $booking->driver->name ?? 'a driver' }}</h3>
                                        </div>
                                        <span class="flex-shrink-0 text-xs font-bold py-1 px-2.5 rounded-full capitalize 
                                            @switch($booking->status) 
                                            @case('pending')
                                             bg-yellow-100 text-yellow-800 
                                             @break 
                                             @case('booked') bg-green-100 text-green-600 
                                             @break 
                                             @case('completed') bg-green-100 text-green-800 
                                             @break @case('cancelled') bg-red-100 text-red-800 
                                             @break 
                                             @case('rejected') bg-red-100 text-red-800 
                                             @break 
                                             @default bg-gray-100 text-gray-800 @endswitch">{{ $booking->status
                                            }}</span>
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div class="flex items-center gap-3"><span
                                                    class="text-primary flex-shrink-0"><svg
                                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                                            clip-rule="evenodd" />
                                                    </svg></span>
                                                <div>
                                                    <p class="text-xs text-gray-500">Date</p>
                                                    <p class="font-semibold text-gray-800">{{
                                                        \Carbon\Carbon::parse($booking->date)->format('D, M j, Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3"><span
                                                    class="text-primary flex-shrink-0"><svg
                                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.414-1.415L11 9.586V6z"
                                                            clip-rule="evenodd" />
                                                    </svg></span>
                                                <div>
                                                    <p class="text-xs text-gray-500">Time</p>
                                                    <p class="font-semibold text-gray-800">{{
                                                        \Carbon\Carbon::parse($booking->departure_time)->format('h:i A')
                                                        }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="my-4 border-t border-dashed border-gray-200"></div>
                                        <div class="space-y-3">
                                            <div class="flex items-center gap-3"><span
                                                    class="text-primary flex-shrink-0"><svg
                                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path
                                                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                                    </svg></span><span class="text-sm text-gray-600">{{ $booking->from
                                                    }} → {{ $booking->to }}</span></div>
                                            <div class="flex items-center gap-3"><span
                                                    class="text-primary flex-shrink-0"><svg
                                                        xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2v4a2 2 0 002 2h8a2 2 0 002-2v-4a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1z"
                                                            clip-rule="evenodd" />
                                                    </svg></span><span class="text-sm text-gray-600">{{
                                                    $booking->payment_type ? ucfirst($booking->payment_type) : 'N/A'
                                                    }}</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-5 py-3 flex justify-between items-center">
                                    <div class="text-lg font-bold text-gray-700">Amount. ${{
                                        number_format($booking->amount ?? "0", 2) }}</div>
                                    @if(in_array($booking->status, ['pending','rejected']))
                                    <form id="cancel-driver-form-{{ $booking->id }}" method="POST"
                                        action="{{ route('driver-booking.cancel', $booking->id) }}">@csrf<button
                                            type="button"
                                            @click.prevent="$dispatch('open-confirm-modal', { formId: 'cancel-driver-form-{{ $booking->id }}', title: 'Cancel Driver Booking', message: 'Are you sure you want to cancel this booking?' })"
                                            class="text-sm font-medium text-red-600 hover:text-red-800 transition-colors">Cancel
                                            Booking</button></form>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div
                                class="lg:col-span-2 text-center py-16 px-6 bg-white rounded-lg shadow-md border-2 border-dashed">
                                <svg class="mx-auto h-16 w-16 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <h3 class="mt-4 text-xl font-medium text-gray-900">No Driver Bookings</h3>
                                <p class="mt-1 text-sm text-gray-500">You haven't booked any personal drivers yet.</p>
                                <div class="mt-6"><a href="{{ route('home') }}"
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary-dark">Find
                                        a Driver</a></div>
                            </div>
                            @endforelse
                        </div>
                        <div class="mt-5">
                            {{ $driverBookings->links() }}
                        </div>
                    </div>

                    {{-- End Driver Bookings --}}

                    {{-- Vehicle Liked --}}
                    <div x-show="activeTab === 'liked'" x-cloak>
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
                        <div class="mt-5">
                            {{ $likedVehicles->links() }}
                        </div>
                    </div>

                    {{-- End Vehicle Liked --}}

                    {{-- Driver Liked --}}
                    <div x-show="activeTab === 'liked_driver'" x-cloak>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @forelse ($likedDrivers as $driver)
                          
                            <x-cards.driver-card :driver="$driver" />
                            @empty
                            <div
                                class="lg:col-span-3 text-center py-16 px-6 bg-white rounded-lg shadow-md border-2 border-dashed">
                                <svg class="mx-auto h-16 w-16 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                                <h3 class="mt-4 text-xl font-medium text-gray-900">No Liked Drivers</h3>
                                <p class="mt-1 text-sm text-gray-500">You haven't liked any drivers yet. Start
                                    exploring!</p>
                                <div class="mt-6">
                                    <a href="{{ route('home') }}"
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary-dark">Browse
                                        Drivers</a>
                                </div>
                            </div>
                            @endforelse
                        </div>
                        <div class="mt-5">
                            {{ $likedDrivers->links() }}
                        </div>
                    </div>
                    {{-- End Driver Liked --}}
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js Confirm Modal Component -->
    <div x-data="confirmDialog()" x-show="show" x-on:open-confirm-modal.window="open($event.detail)"
        x-on:keydown.escape.window="close()" style="display: none;" class="relative z-50">
        <!-- Overlay -->
        <div x-show="show" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75"></div>

        <!-- Modal Panel -->
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="show" x-transition @click.away="close()"
                    class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl sm:my-8 sm:w-full sm:max-w-lg">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-semibold leading-6 text-gray-900" x-text="title"></h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500" x-text="message"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-4">
                        <button @click="close()" type="button"
                            class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                            Cancel
                        </button>
                        <button @click="submitForm()" type="button"
                            class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // This is the JavaScript that powers the global modal
        function confirmDialog() {
            return {
                show: false,
                title: 'Are you sure?',
                message: 'This action cannot be undone.',
                formToSubmit: null,

                open(detail) {
                    this.title = detail.title || this.title;
                    this.message = detail.message || this.message;
                    this.formToSubmit = detail.formId;
                    this.show = true;
                },
                
                close() {
                    this.show = false;
                },
                
                submitForm() {
                    if (this.formToSubmit) {
                        document.getElementById(this.formToSubmit).submit();
                    }
                    this.close();
                }
            }
        }
    </script>
    @endpush
</x-frontend-layout>