<x-frontend-layout>

   <x-home.hero-section :home_page="$home_page" />

{{-- Features Rides Start --}}
 <x-home.featured-rides :featured_rides="$featured_rides"/> 
{{-- Features Rides End --}}

    {{-- Why choose Us start --}}
    <x-home.why-choose-us  :home_page="$home_page"/> 
 {{-- Why choose Us End --}}

 {{-- Featured drivers --}}
    <x-home.featured-drivers :featured_drivers="$featured_drivers"/>
 {{-- End featured Drivers --}}

 {{-- Start Testimonials --}}
<x-home.testimonials :testimonials="$testimonials" />
 {{-- End Testimonials --}}

 {{-- Register CTA Start --}}
    <x-home.register-cta :home_page="$home_page" />
 {{-- Register CTA End --}}

 {{-- Start Faq --}}
    <x-home.faq-section :faqs="$faqs"/>
 {{-- End Faq --}}

 {{-- Start Contact --}}
    <x-home.contact />
   
     {{-- End Contact --}}
 <!-- Include other sections (Featured Rides, Drivers, etc.) as needed -->
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
        <style>
            .hero-image-slider {
                width: 100%;
                max-width: 100%;
                margin: 0;
            }
            .hero-image-slider .slide {
                position: relative;
                width: 100%;
                aspect-ratio: 4 / 3;
            }
            .hero-image-slider .slide img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .hero-image-slider .slick-slide {
                opacity: 0 !important;
                transition: opacity 0.5s ease !important;
            }
            .hero-image-slider .slick-active {
                opacity: 1 !important;
            }
            .hero-image-slider .slick-dots {
                bottom: -30px;
            }
            .hero-image-slider .slick-dots li button:before {
                color: var(--primary);
                font-size: 12px;
            }
            .hero-image-slider .slick-dots li.slick-active button:before {
                color: var(--primary);
            }
        </style>
    @endpush
    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
        <script>
            $(document).ready(function () {
                // Debugging: Log hero_images
                console.log('Hero Images:', {!! json_encode($home_page?->hero_images ?? []) !!});

                // Show skeleton loaders
                $('#hero-skeleton').show();
                $('#car-list-skeleton').show();
                $('#driver-list-skeleton').show();
                $('#hero-content').hide();
                $('#featured-rides-content').hide();
                $('#featured-drivers-content').hide();

                // Ensure images are loaded before initializing slider
                function initializeHeroSlider() {
                    $('.hero-image-slider').slick({
                        dots: true,
                        arrows: false,
                        infinite: true,
                        speed: 500,
                        fade: true,
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        autoplay: true,
                        autoplaySpeed: 5000,
                        adaptiveHeight: false,
                        responsive: [{
                            breakpoint: 768,
                            settings: {
                                dots: false,
                                arrows: false,
                                infinite: true,
                                speed: 500,
                                fade: true,
                                slidesToShow: 1,
                                slidesToScroll: 1,
                                autoplay: true,
                                autoplaySpeed: 5000,
                            }
                        }]
                    });
                }

                // Hide skeletons and show content
                setTimeout(function () {
                    $('#hero-skeleton').fadeOut(300);
                    $('#car-list-skeleton').fadeOut(300);
                    $('#driver-list-skeleton').fadeOut(300);
                    $('#hero-content').fadeIn(500, function () {
                        // Preload images before initializing slider
                        let images = $('.hero-image-slider img');
                        let loadedCount = 0;
                        if (images.length === 0) {
                            initializeHeroSlider();
                            return;
                        }
                        images.each(function () {
                            let img = new Image();
                            img.src = $(this).attr('src');
                            img.onload = img.onerror = function () {
                                loadedCount++;
                                if (loadedCount === images.length) {
                                    initializeHeroSlider();
                                }
                            };
                        });
                    });
                    $('#featured-rides-content').fadeIn(500);
                    $('#featured-drivers-content').fadeIn(500);
                }, 500);

                // Initialize testimonial slider
                $('.testimonial-slider').slick({
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 3000,
                    arrows: false,
                    dots: true,
                    pauseOnHover: true,
                    responsive: [
                        { breakpoint: 1024, settings: { slidesToShow: 2, slidesToScroll: 1 } },
                        { breakpoint: 768, settings: { slidesToShow: 1, slidesToScroll: 1 } }
                    ]
                });
            });
        </script>
    @endpush

</x-frontend-layout>