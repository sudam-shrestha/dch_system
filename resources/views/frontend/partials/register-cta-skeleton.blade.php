<section id="register-cta-skeleton" class="py-0 md:py-10">
    <div class="container mx-auto px-1">
        <div class="border-2 border-gray-200 rounded-2xl">
            <div class="bg-gray-200 rounded-2xl p-8 md:p-12 relative overflow-hidden">
                <div class="flex flex-col lg:flex-row items-center justify-between">
                    <!-- Text Content Placeholder -->
                    <div class="lg:w-1/2 text-center lg:text-left mb-8 lg:mb-0 z-10">
                        <div class="w-3/4 h-8 md:h-10 mx-auto lg:mx-0 bg-gray-300 animate-pulse rounded"></div>
                        <div class="w-5/6 h-4 mx-auto lg:mx-0 mt-4 bg-gray-300 animate-pulse rounded"></div>
                        <div class="w-4/5 h-4 mx-auto lg:mx-0 mt-2 bg-gray-300 animate-pulse rounded"></div>
                        <div class="flex justify-center lg:justify-start space-x-4 mt-8">
                            <div class="w-24 md:w-32 h-10 md:h-12 bg-gray-300 animate-pulse rounded-lg"></div>
                            <div class="w-24 md:w-32 h-10 md:h-12 bg-gray-300 animate-pulse rounded-lg"></div>
                        </div>
                    </div>

                    <!-- Car Image Placeholder -->
                    <div class="lg:w-1/2 flex justify-center lg:justify-end z-10">
                        <div class="w-full max-w-lg h-48 md:h-64 bg-gray-300 animate-pulse rounded"></div>
                    </div>
                </div>
                <!-- Decorative shapes placeholders -->
                <div class="absolute -bottom-16 -left-16 w-48 h-48 border-[20px] border-gray-300/20 rounded-full z-0"></div>
                <div class="absolute -top-10 -right-10 w-32 h-32 border-[20px] border-gray-300/20 rounded-full z-0 hidden md:block"></div>
            </div>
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
</section>