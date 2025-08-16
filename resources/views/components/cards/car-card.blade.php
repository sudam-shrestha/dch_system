@props(['vehicle'])
<div class="flex flex-col items-center ">
    <div class="relative overflow-hidden bg-gray-600 aspect-[5/3] rounded-t-3xl w-full">
        <img class="absolute inset-0 w-full h-full object-cover"
            src="{{ asset(Storage::url($vehicle->pictures[0])) }}" alt="car-image">
    </div>
  

    <div class="flex flex-col justify-between w-full p-[10px] gap-[20px] bg-[#FFFFFF] rounded-b-xl">
        <div class="flex justify-between w-full">
            <h2 class="font-semibold text-[24px] line-clamp-1">{{ Str::limit($vehicle->name, 20) }}</h2>
           @if($vehicle->status == "active")
             <div
                class="inline-flex self-start items-center bg-[#0BBB2B] p-[5px] text-[12px] font-medium text-[#FFFFFF]  rounded-md leading-none tracking-tight mt-2 ">
                <span>Available</span>
            </div>
            @else
            <div
                class="inline-flex self-start items-center bg-[#bb0b20] p-[5px] text-[12px] font-medium text-[#FFFFFF]  rounded-md leading-none tracking-tight mt-2 ">
                <span>Unavailable</span>
            </div>
           @endif
        </div>
        {{-- Trips Part --}}
        <div class="flex justify-between w-full">
            {{-- Svg Stars --}}
           <div class="flex gap-[6px]">
    @php
        $fullStars = floor($vehicle->rating ?? 0);
        $hasHalfStar = ($vehicle->rating ?? 0) - $fullStars >= 0.5;
    @endphp
    @for ($i = 1; $i <= 5; $i++)
        @if ($i <= $fullStars)
            <!-- Full Star -->
            <svg class="block fill-[#F6A926]" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
        @elseif ($hasHalfStar && $i == $fullStars + 1)
            <!-- Half Star -->
            <span class="relative">
                <svg class="block fill-[#F6A926] absolute" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="clip-path: inset(0 50% 0 0);">
                    <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                </svg>
                <svg class="block fill-none stroke-[#D1D5DB]" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                    <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                </svg>
            </span>
        @else
            <!-- Empty Star -->
            <svg class="block fill-none stroke-[#D1D5DB]" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
            </svg>
        @endif
    @endfor
    <!-- Rating and Trips -->
    <div class="flex gap-[6px]">
        <p class="text-[12px] font-medium text-[#000000]">{{ number_format($vehicle->rating ?? 0, 1) }}</p>
        <p class="text-[12px] font-medium text-[#000000]">({{ $vehicle->car_bookings->count() }} trips)</p>
    </div>
</div>
        </div>
        {{-- End Trips Part --}}
        {{-- Seater and Wheel Drive Part --}}
        <div class="flex justify-between items-center w-full">
            <div class="flex gap-[6px] items-center ">

                <div class="flex gap-[6px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M8.482 18h9.49c1.12 0 2.028-.892 2.028-1.993c0-1.507-2.028-1.993-2.028-1.993S14.284 12.596 10 14c0 0-.139-5.127-2.29-10.83c-.425-1.124-1.809-1.508-2.825-.843a1.94 1.94 0 0 0-.846 2.01l2.454 12.06A2.02 2.02 0 0 0 8.482 18m4.018-7.5H18M16 18l-3 4m0 0H8m5 0h5"
                            color="currentColor" />
                    </svg>
                    <p class="text-[12px] font-medium text-[#000000]">{{ $vehicle->seat }} Seater</p>
                </div>

                <div class="flex gap-[6px]">

                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                        <path fill="currentColor" fill-rule="evenodd"
                            d="M12 2.75a9.25 9.25 0 1 0 0 18.5a9.25 9.25 0 0 0 0-18.5M1.25 12C1.25 6.063 6.063 1.25 12 1.25S22.75 6.063 22.75 12S17.937 22.75 12 22.75S1.25 17.937 1.25 12m5.553-.75h2.55a2.74 2.74 0 0 1 .675-1.166l-1.276-2.21a5.25 5.25 0 0 0-1.949 3.376m3.248-4.126l1.275 2.21a2.76 2.76 0 0 1 1.348 0l1.275-2.21A5.2 5.2 0 0 0 12 6.75c-.689 0-1.347.133-1.95.374m5.197.75l-1.276 2.21c.314.322.549.721.675 1.166h2.55a5.25 5.25 0 0 0-1.95-3.375m1.949 4.876h-2.55a2.74 2.74 0 0 1-.675 1.166l1.276 2.21a5.25 5.25 0 0 0 1.949-3.376m-3.248 4.126l-1.275-2.21a2.75 2.75 0 0 1-1.348 0l-1.275 2.21c.602.241 1.26.374 1.949.374s1.347-.133 1.95-.374m-5.197-.75l1.276-2.21a2.75 2.75 0 0 1-.674-1.166h-2.55a5.25 5.25 0 0 0 1.948 3.375m2.634-3.037l-.011-.006l-.01-.006a1.25 1.25 0 0 1-.005-2.151l.015-.008l.015-.01a1.24 1.24 0 0 1 1.217 0l.018.01l.017.01a1.25 1.25 0 0 1-.01 2.15l-.007.005l-.008.005a1.24 1.24 0 0 1-1.231.001M5.25 12a6.75 6.75 0 1 1 13.5 0a6.75 6.75 0 0 1-13.5 0"
                            clip-rule="evenodd" />
                    </svg>
                    <p class="text-[12px] font-medium text-[#000000]">{{ $vehicle->wheel_drive }} Wheel Drive</p>
                </div>
            </div>
        </div>
        {{-- End Seater and Wheel Drive Part --}}

        {{-- Start Transmission Part --}}
        <div class="flex justify-between items-center w-full">
            <div class="flex gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round"
                            d="M8 9v6m4-6v6m-4-3h5c.932 0 1.398 0 1.765-.152a2 2 0 0 0 1.083-1.083C16 10.398 16 9.932 16 9" />
                        <path d="M22 12c0 5.523-4.477 10-10 10S2 17.523 2 12S6.477 2 12 2s10 4.477 10 10Z" />
                    </g>
                </svg>
                <p class="text-[12px] font-medium text-[#000000]">
                    {{ $vehicle->transmission }}
                </p>
            </div>
        </div>

        {{-- End Transmission Part --}}

        {{--  Start Location Part --}}
        <div class="flex justify-between items-center w-full">
            <div class="flex gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                    <g fill="none" fill-rule="evenodd">
                        <path
                            d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                        <path fill="currentColor"
                            d="M12 2a9 9 0 0 1 9 9c0 3.074-1.676 5.59-3.442 7.395a20.4 20.4 0 0 1-2.876 2.416l-.426.29l-.2.133l-.377.24l-.336.205l-.416.242a1.87 1.87 0 0 1-1.854 0l-.416-.242l-.52-.32l-.192-.125l-.41-.273a20.6 20.6 0 0 1-3.093-2.566C4.676 16.589 3 14.074 3 11a9 9 0 0 1 9-9m0 2a7 7 0 0 0-7 7c0 2.322 1.272 4.36 2.871 5.996a18 18 0 0 0 2.222 1.91l.458.326q.222.155.427.288l.39.25l.343.209l.289.169l.455-.269l.367-.23q.293-.186.627-.417l.458-.326a18 18 0 0 0 2.222-1.91C17.728 15.361 19 13.322 19 11a7 7 0 0 0-7-7m0 3a4 4 0 1 1 0 8a4 4 0 0 1 0-8m0 2a2 2 0 1 0 0 4a2 2 0 0 0 0-4" />
                    </g>
                </svg>
                <p class="text-[12px] font-medium text-[#000000] line-clamp-1">{{ collect($vehicle->location_range)->implode(', ') }}</p>
            </div>
        </div>
        {{-- End Location Part  --}}

        {{-- Button  Part --}}
        <div class="flex justify-between items-center w-full">
            <div class="flex gap-4 w-[281px] h-[40px]">
                 {{-- <x-main-button href="{{ route('vehicle.details',$vehicle->slug) }}" >Reserve Now</x-main-button> --}}
                 <x-main-button href="{{route('reservation', $vehicle->id)}}">Reserve Now</x-main-button>
                </a>
                <a class="flex items-center self-start mt-1 bg-[#EBEBEB] rounded-[5px] px-[12px] py-[8px] w-[40px] h-[33px]"
                    href="#">
                    <svg class="block fill-[#000000]" xmlns="http://www.w3.org/2000/svg" width="20" height="18"
                        viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="m8.962 18.91l.464-.588zM12 5.5l-.54.52a.75.75 0 0 0 1.08 0zm3.038 13.41l.465.59zm-5.612-.588C7.91 17.127 6.253 15.96 4.938 14.48C3.65 13.028 2.75 11.335 2.75 9.137h-1.5c0 2.666 1.11 4.7 2.567 6.339c1.43 1.61 3.254 2.9 4.68 4.024zM2.75 9.137c0-2.15 1.215-3.954 2.874-4.713c1.612-.737 3.778-.541 5.836 1.597l1.08-1.04C10.1 2.444 7.264 2.025 5 3.06C2.786 4.073 1.25 6.425 1.25 9.137zM8.497 19.5c.513.404 1.063.834 1.62 1.16s1.193.59 1.883.59v-1.5c-.31 0-.674-.12-1.126-.385c-.453-.264-.922-.628-1.448-1.043zm7.006 0c1.426-1.125 3.25-2.413 4.68-4.024c1.457-1.64 2.567-3.673 2.567-6.339h-1.5c0 2.198-.9 3.891-2.188 5.343c-1.315 1.48-2.972 2.647-4.488 3.842zM22.75 9.137c0-2.712-1.535-5.064-3.75-6.077c-2.264-1.035-5.098-.616-7.54 1.92l1.08 1.04c2.058-2.137 4.224-2.333 5.836-1.596c1.659.759 2.874 2.562 2.874 4.713zm-8.176 9.185c-.526.415-.995.779-1.448 1.043s-.816.385-1.126.385v1.5c.69 0 1.326-.265 1.883-.59c.558-.326 1.107-.756 1.62-1.16z" />
                    </svg>
                </a>
            </div>
        </div>
        {{-- End Button --}}
    </div>
</div>
