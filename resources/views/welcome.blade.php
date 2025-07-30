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
@push('scripts')

<script>
      // Place this script at the bottom of your Blade file or in your main app.js
$(document).ready(function(){

  $('.hero-image-slider').slick({
    // --- DESKTOP SETTINGS (default) ---
    dots: false,
    arrows: false,
    infinite: true,
    speed: 500,
    fade: true,
    cssEase: 'linear',
    autoplay: true,
    autoplaySpeed: 5000,
    
    // --- RESPONSIVE SETTINGS ---
    responsive: [
      {
        breakpoint: 768, // This is the 'md' breakpoint in Tailwind
        settings: {
          dots: false,
          arrows: false,
          infinite: true,
          speed: 500,
          fade: true,
          cssEase: 'linear',
          autoplay: true,
          autoplaySpeed: 5000,
        }
      }
    ]
  });

});
</script>
    <script>
      
    // Initialize the Slick Slider


        $(document).ready(function(){
          $('.testimonial-slider').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            arrows: false,
            dots: false,
            pauseOnHover: true,
            responsive: [
              {
                breakpoint: 1024, // for tablets
                settings: {
                  slidesToShow: 2,
                  slidesToScroll: 1,
                }
              },
              {
                breakpoint: 768, // for mobile
                settings: {
                  slidesToShow: 1,
                  slidesToScroll: 1,
                }
              }
            ]
          });
        });
    </script>
@endpush


</x-frontend-layout>