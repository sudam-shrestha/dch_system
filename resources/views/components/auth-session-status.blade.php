@props(['status' => null, 'type' => 'success']) 
{{-- type can be: success, error, warning, info --}}

@if ($status)
    <div 
        x-data="{ show: true }" 
        x-show="show" 
        x-transition 
        {{ $attributes->merge(['class' => 
            'flex items-center justify-between gap-3 p-3 rounded-lg shadow-md text-sm ' . 
            ($type === 'success' ? 'bg-green-100 text-green-700 border border-green-300' : 
            ($type === 'error' ? 'bg-red-100 text-red-700 border border-red-300' : 
            ($type === 'warning' ? 'bg-yellow-100 text-yellow-700 border border-yellow-300' : 
            'bg-blue-100 text-blue-700 border border-blue-300')))
        ]) }}
    >
        <span class="font-medium">{{ $status }}</span>

        <!-- Cancel button -->
        <button 
            type="button"
            @click="show = false"
            class="text-gray-500 hover:text-gray-700 transition"
        >
            ✕
        </button>
    </div>
@endif

