<section class="my-1 flex flex-col justify-center py-[40px] px-[80px] items-center mb-[80px] animate-pulse">
    {{-- Skeleton for Title --}}
    <div class="h-8 w-1/3 bg-gray-300 rounded-md mt-[40px]"></div>

    {{-- Skeleton for Services Grid --}}
    <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-[40px] mt-[40px]">
        <!-- Repeat 4 times for visual effect -->
        @for ($i = 0; $i < 4; $i++)
        <div class="flex flex-col items-start gap-[20px]">
            <div class="flex gap-[10px] items-center w-full">
                <div class="w-8 h-8 bg-gray-300 rounded-md"></div>
                <div class="h-6 w-1/2 bg-gray-300 rounded-md"></div>
            </div>
            <div class="w-full space-y-2">
                <div class="h-4 bg-gray-200 rounded-md w-full"></div>
                <div class="h-4 bg-gray-200 rounded-md w-5/6"></div>
            </div>
        </div>
        @endfor
    </div>
</section>