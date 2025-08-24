<div class="animate-pulse">
    {{-- Skeleton for CEO Section --}}
    <section class="my-1 flex flex-col justify-center items-center py-10">
        <div class="flex flex-col items-center gap-[50px] text-center mb-[30px]">
            <div class="rounded-full w-[181px] h-[186px] bg-gray-300"></div>
            <div class="h-4 w-64 bg-gray-200 rounded-md"></div>
        </div>
        <div class="text-center w-full max-w-2xl space-y-2 mb-10">
            <div class="h-4 bg-gray-200 rounded-md w-full"></div>
            <div class="h-4 bg-gray-200 rounded-md w-5/6 mx-auto"></div>
        </div>
    </section>
    
    {{-- Skeleton for Team Section --}}
    <section class="my-1 flex flex-col justify-center py-[40px] px-[80px] items-center">
        <div class="h-8 w-1/3 bg-gray-300 rounded-md mt-[40px]"></div>
        <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[40px] mt-[40px]">
            <!-- Repeat 3 times for a row of team members -->
            @for ($i = 0; $i < 3; $i++)
            <div class="flex flex-col items-center">
                <div class="rounded-full w-[181px] h-[186px] bg-gray-300"></div>
                <div class="h-6 w-32 bg-gray-300 rounded-md mt-4"></div>
                <div class="h-4 w-24 bg-gray-200 rounded-md mt-2"></div>
            </div>
            @endfor
        </div>
    </section>
</div>