@props(['testimonials'])
<div id="testimonials-skeleton">
    @include('frontend.partials.testimonials-skeleton')
</div>

<section id="testimonials-content" style="display: none;" class="relative z-10  mx-auto px-12 md:pt-16 md:pb-32 overflow-hidden my-10 bg-[#F6FCFE]">
    <div
        class=" absolute top-0 right-0 w-32 md:w-52 h-32 md:h-52  rounded-full border-[30px] border-[var(--primary)] border-t-transparent border-r-transparent transform -translate-y-1/2 translate-x-1/2 ">
    </div>

    <!-- Bottom-Left Arc -->

    <div
        class=" absolute bottom-0 left-0 w-32 md:w-52 h-32 md:h-52  rounded-full border-[30px] border-[var(--primary)] border-b-transparent border-l-transparent transform translate-y-1/2 -translate-x-1/2 ">
    </div>
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-800">
            Testimonial <span class="text-primary">Reviews</span>
        </h2>
        <p class="text-gray-500 mt-2 text-lg">What our customers have to say about our services</p>
    </div>

    <!-- Testimonial Slider Container -->
  @if($testimonials->count() > 0)
  <div class="testimonial-slider ">
        <!-- Testimonial Card 1 -->
        @forelse($testimonials as $key => $testimonial)
        <div class="px-3">
            <div class="bg-white p-8 rounded-xl shadow-lg text-left">
                <div class="flex items-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                        <!-- Using an image to match the original -->
                        <img class="w-full h-full object-cover rounded-full" src="{{ Storage::url($testimonial->image) }}" alt="User Icon">
                    </div>
                    <div>
                        <h3 class="font-semibold text-xl text-gray-800">{{ $testimonial->name }}</h3>
                        <div class="text-yellow-400 text-xl">
                            <span class="text-yellow-400 text-lg">
                                @php
                                $fullStars = floor($testimonial->rating); // Integer part (e.g., 4 for 4.5)
                                $hasHalfStar = $testimonial->rating - $fullStars >= 0.5; // True if decimal >= 0.5
                                @endphp
                                @for ($i = 1; $i <= 5; $i++) @if ($i <=$fullStars) ★ @elseif ($hasHalfStar &&
                                    $i==$fullStars + 1) ⯪ @else ☆ @endif @endfor </span>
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
        <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No testimonials found</div>
        @endforelse




    </div>
    
    @else
 <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No testimonials found</div>
  @endif
</section>