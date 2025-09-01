<section class="py-16 px-4 sm:px-10 bg-gray-50 animate-pulse">
    {{-- Skeleton for the Title --}}
    <div class="h-8 bg-gray-300 rounded-md w-1/2 mx-auto mb-12"></div>

    {{-- Skeleton for Slider Cards (visually responsive) --}}
    <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4 overflow-hidden">
        @for ($i = 0; $i < 3; $i++)
            {{-- On mobile, each card takes full width. On medium, half. On large, one-third. --}}
            <div class="w-full md:w-1/2 lg:w-1/3 flex-shrink-0 px-2 py-4">
                <div class="bg-white rounded-lg shadow-md p-6 text-center border border-gray-100 h-full">
                    <div class="inline-block p-2 bg-gray-200 rounded-full mb-4">
                        <div class="h-16 w-16 rounded-full bg-gray-300"></div>
                    </div>
                    <div class="h-5 bg-gray-300 rounded-md w-3/4 mx-auto"></div>
                    <div class="h-4 bg-gray-300 rounded-md w-1/2 mx-auto my-4"></div>
                    <div class="space-y-2">
                        <div class="h-3 bg-gray-200 rounded-md w-full"></div>
                        <div class="h-3 bg-gray-200 rounded-md w-5/6 mx-auto"></div>
                    </div>
                    <div class="h-3 bg-gray-200 rounded-md w-1/4 mx-auto mt-5"></div>
                </div>
            </div>
        @endfor
    </div>
</section>