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