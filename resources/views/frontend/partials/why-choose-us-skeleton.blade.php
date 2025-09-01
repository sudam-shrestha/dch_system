<div id="why-choose-us-skeleton" class="py-5 lg:pb-[268px] bg-white">
    <!-- Skeleton for the main grid layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3">
        <!-- Image placeholder (left) -->
        <div class="flex justify-center lg:justify-start">
            <div class="w-[150px] h-[150px] lg:w-[250px] lg:h-[200px] bg-gray-200 animate-pulse rounded-md"></div>
        </div>

        <!-- Text placeholder (center) -->
        <div class="px-4 text-center mt-8 lg:mt-[128px] lg:ml-5 xl:w-[437px]">
            <div class="w-1/2 h-8 lg:h-10 mx-auto bg-gray-200 animate-pulse rounded"></div>
            <div class="w-2/3 h-4 mx-auto mt-2 bg-gray-200 animate-pulse rounded"></div>
            <div class="w-5/6 h-4 mx-auto mt-1 bg-gray-200 animate-pulse rounded"></div>
        </div>
    </div>

    <!-- Skeleton for service cards and right image -->
    <div class="mt-16 lg:mt-14 lg:relative">
        <!-- Service cards placeholder -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-14 px-6 lg:pr-[170px] lg:pl-[248px] lg:gap-y-3 lg:gap-x-14 lg:absolute lg:-top-[30px] lg:right-[100px]">
            @for ($i = 0; $i < 4; $i++)
                <div class="flex items-start gap-10 lg:w-[452px]">
                    <!-- Icon placeholder -->
                    <div class="flex-shrink-0 w-10 h-10 bg-gray-200 animate-pulse rounded-md"></div>
                    <!-- Text placeholder -->
                    <div class="w-full">
                        <div class="w-1/2 h-6 bg-gray-200 animate-pulse rounded"></div>
                        <div class="w-2/3 h-4 mt-1 bg-gray-200 animate-pulse rounded"></div>
                        <div class="w-2/3 h-4 mt-1 bg-gray-200 animate-pulse rounded"></div>
                    </div>
                </div>
            @endfor
        </div>

        <!-- Image placeholder (right) -->
        <div class="flex justify-center mt-12 lg:mt-0 lg:justify-end lg:absolute lg:top-[45px] lg:right-0 overflow-x-hidden">
            <div class="w-[150px] h-[150px] lg:w-[250px] lg:h-[200px] bg-gray-200 animate-pulse rounded-md"></div>
        </div>
    </div>

    <!-- Shimmer animation -->
    <style>
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        .animate-pulse {
            animation: pulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</div>