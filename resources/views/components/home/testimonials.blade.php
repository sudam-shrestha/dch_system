@props(['testimonials'])
    
    <section class="relative z-10  mx-auto px-12 md:pt-16 md:pb-32 overflow-hidden my-10 bg-[#F6FCFE]">
         <div class=" absolute top-0 right-0 w-52 h-52  rounded-full border-[30px] border-[var(--primary)] border-t-transparent border-r-transparent transform -translate-y-1/2 translate-x-1/2 "></div>
  
    <!-- Bottom-Left Arc -->

        <div class=" absolute bottom-0 left-0 w-52 h-52  rounded-full border-[30px] border-[var(--primary)] border-b-transparent border-l-transparent transform translate-y-1/2 -translate-x-1/2 "></div>
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800">
                Testimonial <span class="text-primary">Reviews</span>
            </h2>
            <p class="text-gray-500 mt-2 text-lg">What our customers have to say about our services</p>
        </div>
        
        <!-- Testimonial Slider Container -->
        <div class="testimonial-slider">
            <!-- Testimonial Card 1 -->
          @forelse($testimonials as $key => $testimonial)
              <div class="px-3">
                <div class="bg-white p-8 rounded-xl shadow-lg text-left">
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                            <!-- Using an image to match the original -->
                            <img class="w-10 h-10" src="{{ Storage::url($testimonial->image) }}" alt="User Icon">
                        </div>
                        <div>
                            <h3 class="font-semibold text-xl text-gray-800">{{ $testimonial->name }}</h3>
                            <div class="text-yellow-400 text-xl">
                                <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 leading-relaxed line-clamp-6">
                        {{ $testimonial->message ?? 'No message' }}
                        {{-- {{ Str::limit($testimonial->message, 100) ?? 'No message' }} --}}
                    </p>
                </div>
            </div>
          @empty
              <p class="text-center text-3xl font-bold">No testimonials found.</p>
          @endforelse
            
           

         
        </div>
    </section>
