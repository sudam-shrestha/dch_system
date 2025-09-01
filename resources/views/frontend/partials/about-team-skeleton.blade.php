<div class="animate-pulse">
    {{-- Skeleton for CEO Section --}}
    <section class="my-2 flex flex-col items-center justify-center py-10">
        <div class="flex flex-col items-center gap-12 text-center mb-8">
            <!-- Perfect Circle Skeleton -->
            <div class="w-44 h-44 bg-gray-300 rounded-full"></div>
            <div class="h-4 w-64 bg-gray-200 rounded-md"></div>
        </div>
        <div class="w-full max-w-2xl space-y-2 text-center mb-10">
            <div class="h-4 w-full bg-gray-200 rounded-md"></div>
            <div class="h-4 w-5/6 mx-auto bg-gray-200 rounded-md"></div>
        </div>
    </section>

    {{-- Skeleton for Team Section --}}
    <section class="my-2 flex flex-col items-center justify-center py-10 px-6 sm:px-20">
        <div class="h-8 w-1/3 bg-gray-300 rounded-md mt-10"></div>
        <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 mt-10">
            @for ($i = 0; $i < 3; $i++)
                <div class="flex flex-col items-center">
                    <!-- Perfect Circle Skeleton -->
                    <div class="w-32 h-32 sm:w-36 sm:h-36 lg:w-40 lg:h-40 bg-gray-300 rounded-full"></div>

                    <!-- Name Skeleton -->
                    <div class="h-5 w-32 bg-gray-300 rounded-md mt-4"></div>

                    <!-- Designation Skeleton (smaller & shorter) -->
                    <div class="h-12 w-28 bg-gray-200 rounded-md mt-2 "></div>
                </div>
            @endfor
        </div>
    </section>
</div>
