<x-frontend-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-24">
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
                         {{-- ADDED: Search Input --}}
                        <div class="mb-4">
                            <input type="text" id="vehicle-booking-search" name="query" placeholder="Search by location or vehicle name..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-[var(--primary)] focus:ring-[var(--primary)]">
                        </div>
                         {{-- ADDED: Content Wrapper for AJAX --}}
                        <div id="vehicle-bookings-content">
                            @include('frontend.dashboard.partials.vehicle_bookings_list')
                        </div>
                       {{-- <div id="vehicle-booking-pagination" class="pagination flex justify-center text-sm mb-8" @if($carBookings->isEmpty()) style="display: none;" @endif>
                            @include('frontend.dashboard.partials.pagination', ['paginator' => $carBookings, 'type' => 'vehicle_bookings'])
                        </div> --}}
                       
                    </div>

                    <!-- Driver Bookings Panel -->
                    <div x-show="activeTab === 'driver'" x-cloak>
                         {{-- ADDED: Search Input --}}
                         <div class="mb-4">
                            <input type="text" id="driver-booking-search" name="query" placeholder="Search by location or driver name..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-[var(--primary)] focus:ring-[var(--primary)]">
                        </div>
                        {{-- ADDED: Content Wrapper for AJAX --}}
                        <div id="driver-bookings-content">
                            @include('frontend.dashboard.partials.driver_bookings_list')
                        </div>
                        {{-- <div id="driver-booking-pagination" class="pagination flex justify-center text-sm mb-8" @if($driverBookings->isEmpty()) style="display: none;" @endif>
                            @include('frontend.dashboard.partials.pagination', ['paginator' => $driverBookings, 'type' => 'driver_bookings'])
                        </div> --}}
                        
                    </div>

                    {{-- End Driver Bookings --}}

                    {{-- Vehicle Liked --}}
                    <div x-show="activeTab === 'liked'" x-cloak>
                        {{-- ADDED: Search Input --}}
                         <div class="mb-4">
                            <input type="text" id="liked-vehicle-search" name="query" placeholder="Search by vehicle name or location..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-[var(--primary)] focus:ring-[var(--primary)]">
                        </div>
                        {{-- ADDED: Content Wrapper for AJAX --}}
                        <div id="liked-vehicles-content">
                             @include('frontend.dashboard.partials.liked_vehicles_list')
                        </div>
                        {{-- <div id="liked-vehicle-pagination" class="pagination flex justify-center text-sm mb-8" @if($likedVehicles->isEmpty()) style="display: none;" @endif>
                            @include('frontend.dashboard.partials.pagination', ['paginator' => $likedVehicles, 'type' => 'liked_vehicles'])
                        </div> --}}
                       
                    </div>

                    {{-- End Vehicle Liked --}}

                    {{-- Driver Liked --}}
                    <div x-show="activeTab === 'liked_driver'" x-cloak>
                        {{-- ADDED: Search Input --}}
                         <div class="mb-4">
                            <input type="text" id="liked-driver-search" name="query" placeholder="Search by driver name or location..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-[var(--primary)] focus:ring-[var(--primary)]">
                        </div>
                        {{-- ADDED: Content Wrapper for AJAX --}}
                        <div id="liked-drivers-content">
                            @include('frontend.dashboard.partials.liked_drivers_list')
                        </div>
                        {{-- <div id="liked-driver-pagination" class="pagination flex justify-center text-sm mb-8" @if($likedDrivers->isEmpty()) style="display: none;" @endif>
                            @include('frontend.dashboard.partials.pagination', ['paginator' => $likedDrivers, 'type' => 'liked_drivers'])
                        </div> --}}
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
                       <button @click="confirmAction()" type="button"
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
        function confirmDialog() {
            return {
                show: false,
                title: 'Are you sure?',
                message: 'This action cannot be undone.',
                actionUrl: null,
                cardToRemoveId: null,
                gridWrapperId: null,
                emptyStateId: null,
                paginationId: null,

                open(detail) {
                    this.title = detail.title || this.title;
                    this.message = detail.message || this.message;
                    this.actionUrl = detail.action;
                    this.cardToRemoveId = detail.cardId;
                    this.gridWrapperId = detail.gridWrapperId;
                    this.emptyStateId = detail.emptyStateId;
                    this.paginationId = detail.paginationId;
                    this.show = true;
                },
                
                close() {
                    this.show = false;
                },
                
                async confirmAction() {
                    if (!this.actionUrl) return;

                    try {
                        const response = await fetch(this.actionUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                        });

                        const data = await response.json();

                        if (response.ok) {
                            const card = document.getElementById(this.cardToRemoveId);
                            const gridWrapper = document.getElementById(this.gridWrapperId);
                            
                            if (card) {
                                card.style.transition = 'opacity 0.3s, transform 0.3s';
                                card.style.opacity = '0';
                                card.style.transform = 'scale(0.9)';
                                setTimeout(() => {
                                    card.remove();
                                    if (gridWrapper && gridWrapper.children[0] && gridWrapper.children[0].children.length === 0) {
                                        const emptyState = document.getElementById(this.emptyStateId);
                                        const pagination = document.getElementById(this.paginationId);
                                        gridWrapper.style.display = 'none';
                                        if (pagination) pagination.style.display = 'none';
                                        if (emptyState) emptyState.style.display = 'block';
                                    }
                                }, 300);
                            }
                            
                            window.dispatchEvent(new CustomEvent('show-flash-message', { detail: { type: 'success', message: data.message }}));
                        } else {
                            throw new Error(data.message || 'An unknown error occurred.');
                        }

                    } catch (error) {
                        window.dispatchEvent(new CustomEvent('show-flash-message', { detail: { type: 'error', message: error.message }}));
                    } finally {
                        this(stats) this.close();
                    }
                }
            }
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let searchTimeout;

            function performSearch(url, data, target, paginationTarget) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        $(target).html(response.content);
                        $(paginationTarget).html(response.pagination);
                    },
                    error: function(xhr) {
                        console.error('An error occurred:', xhr.responseText);
                    }
                });
            }

            function debounceSearch(input, type, target, paginationTarget) {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const query = $(input).val();
                    const url = "{{ route('dashboard.search') }}";
                    performSearch(url, { query: query, type: type }, target, paginationTarget);
                }, 500);
            }

            $('#vehicle-booking-search').on('keyup', function() {
                debounceSearch(this, 'vehicle_bookings', '#vehicle-bookings-content', '#vehicle-booking-pagination');
            });
            $('#driver-booking-search').on('keyup', function() {
                debounceSearch(this, 'driver_bookings', '#driver-bookings-content', '#driver-booking-pagination');
            });
            $('#liked-vehicle-search').on('keyup', function() {
                debounceSearch(this, 'liked_vehicles', '#liked-vehicles-content', '#liked-vehicle-pagination');
            });
            $('#liked-driver-search').on('keyup', function() {
                debounceSearch(this, 'liked_drivers', '#liked-drivers-content', '#liked-driver-pagination');
            });

            function attachPaginationListeners(containerSelector, inputSelector, type, paginationSelector) {
                $(document).on('click', `${containerSelector} .pagination a, ${paginationSelector} .pagination-link`, function(e) {
                    e.preventDefault();
                    const url = $(this).attr('href') || $(this).data('url');
                    const query = $(inputSelector).val();
                    if (url) {
                        performSearch(url, { query: query, type: type }, containerSelector, paginationSelector);
                    }
                });
            }

            attachPaginationListeners('#vehicle-bookings-content', '#vehicle-booking-search', 'vehicle_bookings', '#vehicle-booking-pagination');
            attachPaginationListeners('#driver-bookings-content', '#driver-booking-search', 'driver_bookings', '#driver-booking-pagination');
            attachPaginationListeners('#liked-vehicles-content', '#liked-vehicle-search', 'liked_vehicles', '#liked-vehicle-pagination');
            attachPaginationListeners('#liked-drivers-content', '#liked-driver-search', 'liked_drivers', '#liked-driver-pagination');
        });
    </script>
    @endpush
</x-frontend-layout>