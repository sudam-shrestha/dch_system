<section id="testimonials-skeleton" class="relative z-10 mx-auto px-12 md:pt-16 md:pb-32 overflow-hidden my-10 bg-[#F6FCFE]">
    <!-- Top-Right Arc Placeholder -->
    <div class="absolute top-0 right-0 w-32 md:w-52 h-32 md:h-52 rounded-full border-[30px] border-gray-200 border-t-transparent border-r-transparent transform -translate-y-1/2 translate-x-1/2"></div>

    <!-- Bottom-Left Arc Placeholder -->
    <div class="absolute bottom-0 left-0 w-32 md:w-52 h-32 md:h-52 rounded-full border-[30px] border-gray-200 border-b-transparent border-l-transparent transform translate-y-1/2 -translate-x-1/2"></div>

    <!-- Title and Subtitle Placeholder -->
    <div class="text-center mb-12">
        <div class="w-3/4 h-8 md:h-10 mx-auto bg-gray-200 animate-pulse rounded"></div>
        <div class="w-5/6 h-4 mx-auto mt-2 bg-gray-200 animate-pulse rounded"></div>
    </div>

    <!-- Testimonial Slider Placeholder -->
    <div class="testimonial-slider flex flex-row gap-6 px-3">
        @for ($i = 0; $i < 3; $i++)
            <div class="px-3 w-full md:w-1/3">
                <div class="bg-white p-8 rounded-xl shadow-lg text-left min-h-[200px]">
                    <div class="flex items-center mb-4">
                        <!-- Image Placeholder -->
                        <div class="w-20 h-14 rounded-full bg-gray-200 animate-pulse mr-4"></div>
                        <div class="w-full">
                            <!-- Name Placeholder -->
                            <div class="w-1/2 h-6 bg-gray-200 animate-pulse rounded"></div>
                            <!-- Rating Placeholder -->
                            <div class="w-3/4 h-4 mt-2 bg-gray-200 animate-pulse rounded"></div>
                        </div>
                    </div>
                    <!-- Message Placeholder (flexible for varying content length) -->
                    <div class="space-y-2">
                        <div class="w-full h-4 bg-gray-200 animate-pulse rounded"></div>
                        <div class="w-5/6 h-4 bg-gray-200 animate-pulse rounded"></div>
                        <div class="w-4/5 h-4 bg-gray-200 animate-pulse rounded"></div>
                        <div class="w-3/4 h-4 bg-gray-200 animate-pulse rounded"></div>
                    </div>
                </div>
            </div>
        @endfor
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
</section>