@props([
    'position' => 'top-right' // Default position
])

@php
    // This part handles traditional PHP session messages that exist on initial page load
    $message = session('success') ?? session('error') ?? session('warning') ?? session('info');
    $type = session('success') ? 'success' : (session('error') ? 'error' : (session('warning') ? 'warning' : 'info'));
@endphp

<div x-data="{ show: false, type: '', message: '' }" 
     x-init="
         @if (session('success'))
             message = '{{ session('success') }}';
             type = 'success';
             show = true;
             setTimeout(() => show = false, 3000);
             @php session()->forget('success'); @endphp
         @elseif (session('error'))
             message = '{{ session('error') }}';
             type = 'error';
             show = true;
             setTimeout(() => show = false, 3000);
             @php session()->forget('error'); @endphp
         @elseif (session('info'))
             message = '{{ session('info') }}';
             type = 'info';
             show = true;
             setTimeout(() => show = false, 3000);
             @php session()->forget('info'); @endphp
         @elseif (session('warning'))
             message = '{{ session('warning') }}';
             type = 'warning';
             show = true;
             setTimeout(() => show = false, 3000);
             @php session()->forget('warning'); @endphp
         @elseif (session('notice'))
             message = '{{ session('notice') }}';
             type = 'notice';
             show = true;
             setTimeout(() => show = false, 3000);
             @php session()->forget('notice'); @endphp
         @endif
     " 
     class="fixed z-[9999] w-full max-w-[400px]"
     :class="{
         'top-4 left-4': '{{ $position }}' === 'top-left',
         'top-4 right-4': '{{ $position }}' === 'top-right',
         'bottom-4 left-4': '{{ $position }}' === 'bottom-left',
         'bottom-4 right-4': '{{ $position }}' === 'bottom-right',
         'top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2': '{{ $position }}' === 'center'
     }">
    <div x-show="show" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-300 transform"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         :class="{
             'bg-green-100 border-l-4 border-green-500 text-green-700': type === 'success',
             'bg-red-100 border-l-4 border-red-500 text-red-700': type === 'error',
             'bg-blue-100 border-l-4 border-blue-500 text-blue-700': type === 'info',
             'bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700': type === 'warning',
             'bg-gray-100 border-l-4 border-gray-500 text-gray-700': type === 'notice'
         }"
         class="p-4 rounded-lg shadow-lg flex items-center justify-between">
        <div class="flex items-center">
            <svg x-show="type === 'success'" class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <svg x-show="type === 'error'" class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            <svg x-show="type === 'info'" class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <svg x-show="type === 'warning'" class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <svg x-show="type === 'notice'" class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <p x-text="message"></p>
        </div>
        <button @click="show = false" class="text-gray-500 hover:text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
</div>