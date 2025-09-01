<x-frontend-layout>

    <x-home.hero-section :home_page="$home_page" />

    {{-- Features Rides Start --}}

    <x-home.featured-rides :featured_rides="$featured_rides" />

    {{-- Features Rides End --}}

    {{-- Why choose Us start --}}


    <x-home.why-choose-us :home_page="$home_page" />

    {{-- Why choose Us End --}}

    {{-- Featured drivers --}}
    <x-home.featured-drivers :featured_drivers="$featured_drivers" />
    {{-- End featured Drivers --}}

    {{-- Start Testimonials --}}
    <x-home.testimonials :testimonials="$testimonials" />
    {{-- End Testimonials --}}

    {{-- Register CTA Start --}}
    <x-home.register-cta :home_page="$home_page" />
    {{-- Register CTA End --}}

    {{-- Start Faq --}}
    <x-home.faq-section :faqs="$faqs" />
    {{-- End Faq --}}

    {{-- Start Contact --}}
    <x-home.contact />

    {{-- End Contact --}}
    <!-- Include other sections (Featured Rides, Drivers, etc.) as needed -->
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    @endpush
    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
        <script>
            (function($) {

                $('#hero-content').hide();
                $('#featured-rides-content').hide();
                $('#featured-drivers-content').hide();
                $('#why-choose-us-content').hide();
                $('#faq-content').hide();
                $('#testimonials-content').hide();
                $('#register-cta-content').hide();

                // The 'load' event fires only when the entire page, including all images, is fully loaded.
                // This is the most accurate way to handle a preloader.
                $(window).on('load', function() {
                    // Optional: Add a small delay for UX. This prevents a jarring "flash"
                    // if the page loads extremely fast. It ensures the loader is visible
                    // for a minimum amount of time, making the transition feel smoother.
                    const minimumLoaderTime = 2000;

                    setTimeout(function() {
                        // Create a function to handle the fade-in and slider initializations
                        function showContent() {
                            // Fade out all skeletons simultaneously
                            $('[id$="-skeleton"]').fadeOut(
                            300); // Selects all elements with an ID ending in "-skeleton"

                            // Fade in all real content
                            $('#hero-content').fadeIn(500, initializeHeroSlider);
                            $('#featured-rides-content').fadeIn(500);
                            $('#featured-drivers-content').fadeIn(500);
                            $('#why-choose-us-content').fadeIn(500);
                            $('#faq-content').fadeIn(500);
                            $('#register-cta-content').fadeIn(500);
                            $('#testimonials-content').fadeIn(500, initializeTestimonialSlider);
                        }

                        showContent();

                    }, minimumLoaderTime);
                });

                // Function to initialize hero slider
                function initializeHeroSlider() {
                    $('.hero-image-slider').slick({
                        dots: false,
                        arrows: false,
                        infinite: true,
                        speed: 500,
                        fade: true,
                        autoplay: true,
                        autoplaySpeed: 5000
                    });
                }

                // Function to initialize testimonial slider
                function initializeTestimonialSlider() {
                    $('.testimonial-slider').slick({
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        autoplay: true,
                        autoplaySpeed: 3000,
                        arrows: false,
                        dots: true,
                        pauseOnHover: true,
                        responsive: [{
                                breakpoint: 1024,
                                settings: {
                                    slidesToShow: 2
                                }
                            }, // tablet
                            {
                                breakpoint: 768,
                                settings: {
                                    slidesToShow: 1
                                }
                            } // mobile
                        ]
                    });
                }

            })(jQuery); // Pass jQuery to the IIFE
        </script>
    @endpush

</x-frontend-layout>
