<!-- frontend/partials/testimonials-skeleton.blade.php -->
<section class="relative z-10 mx-auto px-4 sm:px-6 md:px-12 pt-12 pb-20 md:pt-16 md:pb-32 overflow-hidden my-10 bg-[#F6FCFE]">
    <!-- Decorative Arcs -->
    <div class="absolute top-0 right-0 w-20 sm:w-28 md:w-52 h-20 sm:h-28 md:h-52 rounded-full border-[16px] md:border-[30px] border-[var(--primary)] border-t-transparent border-r-transparent transform -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-20 sm:w-28 md:w-52 h-20 sm:h-28 md:h-52 rounded-full border-[16px] md:border-[30px] border-[var(--primary)] border-b-transparent border-l-transparent transform translate-y-1/2 -translate-x-1/2"></div>

    <!-- Section Title -->
    <div class="text-center mb-12 animate-pulse">
        <div class="h-8 w-40 sm:w-56 mx-auto bg-gray-200 rounded-md"></div>
        <div class="h-4 w-64 sm:w-80 mx-auto mt-4 bg-gray-200 rounded-md"></div>
    </div>

    <!-- Responsive Skeleton Grid (matches Slick breakpoints) -->
 <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-1 lg:grid-cols-3 gap-6">

        @for ($i = 0; $i < 3; $i++)
        <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg animate-pulse">
            <div class="flex items-center mb-4">
                <!-- Avatar Skeleton -->
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gray-200 mr-4"></div>
                <div>
                    <!-- Name Skeleton -->
                    <div class="h-4 w-24 sm:w-32 bg-gray-200 rounded mb-2"></div>
                    <!-- Rating Skeleton -->
                    <div class="h-4 w-20 sm:w-24 bg-gray-200 rounded"></div>
                </div>
            </div>
            <!-- Message Skeleton -->
            <div class="space-y-2">
                <div class="h-4 bg-gray-200 rounded w-full"></div>
                <div class="h-4 bg-gray-200 rounded w-5/6"></div>
                <div class="h-4 bg-gray-200 rounded w-4/6"></div>
                <div class="h-4 bg-gray-200 rounded w-2/3"></div>
            </div>
        </div>
        @endfor
    </div>
</section>
