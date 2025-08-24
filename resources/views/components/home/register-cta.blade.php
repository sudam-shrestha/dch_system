  @props(['home_page'])
  <div id="register-cta-skeleton">
    @include('frontend.partials.register-cta-skeleton')
</div>


    <section id="register-cta-content" style="display: none;" class=" py-0 md:py-10 selection:bg-[var(--primary)] selection:text-white">
        <div class="container mx-auto px-1">
            <div class="border-2 border-primary rounded-2xl ">
                <div class="bg-primary rounded-2xl p-8 md:p-12 relative overflow-hidden">
                    <div class="flex flex-col lg:flex-row items-center justify-between">
                        <!-- Text Content -->
                        <div class="lg:w-1/2 text-white text-center lg:text-left mb-8 lg:mb-0 z-10">
                            <h2 class="text-4xl font-bold mb-4">{{ $home_page->register_cta_title ?? 'Register Now' }}</h2>
                            <p class="mb-8 opacity-90">
                                {!! $home_page->register_cta_description ?? 'We offer wide range of cars and drivers that suits your needs.' !!}
                            </p>
                            <div class="flex justify-center lg:justify-start space-x-4">
                                <a href="#contact" class="bg-white text-primary font-bold py-2 md:py-3 px-4 md:px-8 rounded-lg shadow-md hover:bg-gray-100 transition duration-300 whitespace-wrap">Contact Us</a>
                                <a href="{{ route('register') }}" class="bg-white text-primary font-bold py-2 md:py-3 px-4 md:px-8 rounded-lg shadow-md hover:bg-gray-100 transition duration-300 whitespace-wrap">Register Now</a>
                            </div>
                        </div>

                        <!-- Car Image -->
                        <div class="lg:w-1/2 flex justify-center lg:justify-end z-10">
                          @if($home_page && $home_page->register_cta_image)
                              <img src="{{ Storage::url($home_page->register_cta_image) }}" alt="White Pickup Truck" class="w-full max-w-lg">
                           @else
                              <img src="{{ asset('images/register-cta.png') }}" alt="White Pickup Truck" class="w-full max-w-lg">
                          @endif
                        </div>
                    </div>
                    
                    <!-- Decorative shapes inside CTA -->
                    <div class="absolute -bottom-16 -left-16 w-48 h-48 border-[20px] border-white/20 rounded-full z-0"></div>
                     <div class="absolute -top-10 -right-10 w-32 h-32 border-[20px] border-white/20 rounded-full z-0 hidden md:block"></div>
                </div>
            </div>
        </div>
    </section>