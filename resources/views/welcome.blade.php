<x-frontend-layout>

   <x-home.hero-section/>

{{-- Features Rides Start --}}
 <x-home.featured-rides :featured_rides="$featured_rides"/> 
{{-- Features Rides End --}}

    {{-- Why choose Us start --}}
    <x-home.why-choose-us/> 
 {{-- Why choose Us End --}}

 {{-- Featured drivers --}}
    <x-home.featured-drivers :featured_drivers="$featured_drivers"/>
 {{-- End featured Drivers --}}

 {{-- Start Faq --}}
    <x-home.faq-section :faqs="$faqs"/>
 {{-- End Faq --}}
     
   


</x-frontend-layout>