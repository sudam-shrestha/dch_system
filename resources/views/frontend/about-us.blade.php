<x-frontend-layout>

    <section class="mt-10 md:mt-[129px]    selection:bg-[var(--primary)] selection:text-white">
        <div class="hero-section grid md:grid-cols-2 gap-[24px] ">
            <div class="ml-16  order-last md:order-first flex justify-center flex-col">
                <p class="font-bold text-[32px] sm:text-[38px] md:text-[48px]  whitespace-wrap text-primary -mt-16  ">
                    {{ $about->title ?? 'About Us' }}</p>
                <p class="mt-1 whitespace-wrap font-medium text-[18px] ">{{ $about->sub_title ?? 'Driving Trust, Comfort, and Connection.' }}</p>
                <p class="mb-4 whitespace-wrap font-regular mt-[32px] text-[14px] text-justify ">
                    {!! $about->description ?? 'We offer wide range of cars and drivers that suits your needs.' !!}
                </p>

            </div>
            <div class="order-first md:order-last  ">
               @if($about && $about->image)
                 <img class="w-full h-auto " src="{{ Storage::url($about->image) }}" alt="{{ __('Hero Image') }}">
                @else
                <img class="w-full h-auto " src="{{ asset('images/header_car.png') }}" alt="{{ __('Hero Image') }}"> 
               @endif
            </div>

        </div>
    </section>
    {{-- Our Vision --}}
    <section class="my-10  selection:bg-[var(--primary)] selection:text-white">
        <div class="gap-[30px] mb-6 ">
            <h2 class="text-[32px] font-medium text-center">Our Vision</h2>
            <p class="text-center text-[18px] ">
              
                    <div class="text-center">{!!  $about->vision_description ?? 'Our vision is to revolutionize the way people travel and connect with trusted drivers, enabling
                individuals and businesses to make informed decisions about their travel experiences.' !!}</div>
               
            </p>
        </div>
        <div class="my-1 ">
            {{-- Box start --}}
            <div class="bg-[var(--light-primary)]  py-[40px] gap-[24px]  grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 px-[80px] ">

                <div class="box px-[58px] py-[30px] gap-[10px]">
                    <div class="flex gap-1">
                        <h3 class="text-[48px] font-regular text-primary" id="years-of-services"> </h3>
                        <span class="text-[48px] font-regular text-primary">+</span>
                    </div>
                    <p class="font-normal text-[24px] text-primary whitespace-nowrap">Years of services</p>
                </div>
                <div class="box px-[58px] py-[30px] gap-[10px]">
                    <div class="flex gap-2">
                        <h3 class="text-[48px] font-regular text-primary" id="secure-percent"></h3>
                        <span class="text-[48px] font-regular text-primary">+</span>
                    </div>
                    <p class="font-normal text-[24px] text-primary whitespace-nowrap">Secure</p>
                </div>
                <div class="box px-[58px] py-[30px] gap-[10px]">
                    <div class="flex gap-2">
                        <h3 class="text-[48px] font-regular text-primary" id="postive-review"></h3>
                        <span class="text-[48px] font-regular text-primary">+</span>
                    </div>
                    <p class="font-normal text-[24px] text-primary whitespace-nowrap">Positive review</p>
                </div>
                <div class="box px-[58px] py-[30px] gap-[10px]">
                    <div class="flex gap-2">
                        <h3 class="text-[48px] font-regular text-primary" id="rider-count"></h3>
                        <span class="text-[48px] font-regular text-primary">+</span>
                    </div>
                    <p class="font-normal text-[24px] text-primary whitespace-nowrap">Riders</p>
                </div>
            </div>
        </div>
    </section>
    {{-- End Our Vision --}}
    {{-- CEO image --}}
    <section class="my-1 flex flex-col justify-center items-center selection:bg-[var(--primary)] selection:text-white">
        <div class="flex flex-col items-center gap-[50px] text-center mb-[30px]">
           @if($about && $about->CEO_image)
             <img src="{{ Storage::url($about->CEO_image) }}" class="rounded-full w-[181px] h-[186px] object-contain"
                alt="CEO-img">
            @else
            <img src="{{ asset('images/CEO.png') }}" class="rounded-full w-[181px] h-[186px] object-contain"
                alt="CEO-img">
           @endif

            <p class="font-normal text-[18px]">
                {{ $about->CEO_title ?? 'A word from our CEO' }} - <span class="font-bold">{{ $about->CEO_name ?? 'John Doe' }}</span>
            </p>
        </div>
        <div class="text-center flex justify-center items-center whitespace-nowrap">
            <div class="text-center">
                @if($about && $about->CEO_quotes && is_array($about->CEO_quotes))
        @foreach($about->CEO_quotes as $quote)
            <p>"{!! nl2br(e($quote)) !!}"</p>
        @endforeach
    @else
        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
    @endif
            </div>
        </div>
    </section>
    {{-- CEO Image End --}}
    {{-- Meet Our Team --}}
    <section
        class="my-1  flex flex-col justify-center py-[40px] px-[80px] items-center selection:bg-[var(--primary)] selection:text-white">
        <h3 class="text-[32px]  font-medium mt-[40px]">Meet Our Team</h3>
        @if($about && $about->teamMembers)
        <div class="w-full grid grid-col-1 md:grid-cols-2 lg:grid-cols-3 gap-[40px] mt-[40px]">
            @forelse($about->teamMembers as $key => $teamMember)
                  {{-- Team member --}}
            <div class="team-member flex flex-col items-center">
                <div class="mb-1">
                    <img src="{{ Storage::url($teamMember->image) }}"
                        class="rounded-full w-[181px] h-[186px] object-cover" alt="CEO-img-{{ $key }}">
                </div>
                <p class=" flex flex-col py-[10px] px-[10px] text-[12px] text-center">
                    <span class=" block font-medium text-[20px]">{{ $teamMember->name }}</span>
                    <span class=" block font-normal">{{ $teamMember->position }}</span>
                </p>
            </div>
            {{-- End Team member --}}
         @empty
            <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No testimonials found</div>
         @endforelse
         
        </div>
        @else
           <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No testimonials found</div>
        @endif

    </section>
    {{-- End Meet Our Team --}}
    {{-- Services --}}
    <section
        class="my-1  flex flex-col justify-center py-[40px] px-[80px] items-center selection:bg-[var(--primary)] selection:text-white mb-[80px]">
        <h3 class="text-[32px]  font-medium mt-[40px]">Our services</h3>
        @if($about && $about->services)
        <div class="w-full grid grid-col-1  lg:grid-cols-2 gap-[24px] mt-[40px]">
            @forelse($about->services as $key => $service)
                <div class=" flex flex-col items-start gap-[20px] flex-wrap">
                <div class="flex gap-[10px] items-center justify-start">
                    <div class="text-primary">
                        {!! $service->svg !!}
                    </div>
                    <h3 class="font-medium text-[24px] border-b-2 border-spacing-1 border-[#000000]  leading-tight pb-0 cursor-pointer">{{ $service->title }}</h3>
                </div>
                <div class="flex gap-[10px] items-center justify-start">
                    <p class="text-justify">
                       {!! $service->description !!}
                    </p>
                </div>
            </div>
          @empty
           <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No testimonials found</div>
          @endforelse
          
          
        </div>
        @else
          <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No services found</div>
        @endif

    </section>
    @push('scripts')
        <script>
            
document.addEventListener("DOMContentLoaded", () => {
    function counter(id, start, end, duration) {
        let obj = document.getElementById(id);
        let startTime = null;

        function animate(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            const current = Math.floor(progress * (end - start) + start);
            obj.textContent = current;

            if (progress < 1) {
                requestAnimationFrame(animate);
            }
        }

        requestAnimationFrame(animate);
    }

    counter("years-of-services", 0, {{ $about->years_of_services ?? 10 }}, 2000);
    counter("secure-percent", 0, {{ $about->secure_percent ?? 100 }}, 2000);
    counter("postive-review", 0, {{ $about->postive_reviews_count ?? 200 }}, 2000);
    counter("rider-count", 0, {{ $about->riders_count ?? 1000 }}, 2000);
});









        </script>
    @endpush
    {{-- End services --}}
</x-frontend-layout>