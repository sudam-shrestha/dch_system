<section id="faq-skeleton" class="container py-10">
    <!-- Title Placeholder -->
    <div class="w-3/4 h-8 md:h-10 mx-auto bg-gray-200 animate-pulse rounded my-10"></div>

    <!-- FAQ Items Placeholder -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 my-4">
        @for ($i = 0; $i < 6; $i++)
            <div class="mb-3 rounded-lg border bg-gray-50 shadow-sm">
                <!-- Header Placeholder -->
                <div class="py-3 px-5 flex justify-between items-center">
                    <div class="w-3/4 h-5 md:h-6 bg-gray-200 animate-pulse rounded"></div>
                    <div class="w-5 h-5 bg-gray-200 animate-pulse rounded"></div>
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