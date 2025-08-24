@props(['home_page'])


<div id="why-choose-us-skeleton">
    @include('frontend.partials.why-choose-us-skeleton')
</div>


<section id="why-choose-us-content" style="display: none;" class="py-5 lg:pb-[268px] bg-white selection:bg-[var(--primary)] selection:text-white">

   
    <div class="grid grid-cols-1 lg:grid-cols-3">
        <div class="flex justify-center lg:justify-start">
            @if($home_page && $home_page->why_us_images)
                <img src="{{ Storage::url($home_page->why_us_images[0])  }}" alt="Taxi illustration">
            @else
                <img src="{{ asset('images/front-car2.png') }}" alt="Taxi illustration">
            @endif
        </div>

        <div class="px-4 text-center mt-8 lg:mt-[128px] lg:ml-5 xl:w-[437px]">
            <h2 class="font-bold text-3xl lg:text-[32px] leading-tight lg:leading-[55px]">
                Why <span class="text-primary">Choose</span> Us?
            </h2>
            <p class="text-sm font-normal text-[#585858] mt-2">
               {!! $home_page->why_us_subtitle ?? 'We offer wide range of cars and drivers that suits your needs.' !!}
            </p>
        </div>
    </div>

    <div class="mt-12 lg:mt-0 lg:relative ">
        @if($home_page && $home_page->whyUs)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-14 px-6 lg:pr-[170px] lg:pl-[248px] lg:gap-y-3 lg:gap-x-14 lg:absolute lg:-top-[30px] lg:right-[100px]">
                @forelse($home_page->whyUs as $service)
                <div class="flex items-start gap-6 lg:w-[452px] lg:pr-20">
                    <div class="flex-shrink-0 text-lg text-white flex items-center justify-center p-2 w-10 h-10 bg-primary rounded-md shadow-sm">
                        {!! $service->svg ?? '<i class="fa-solid fa-phone "></i>' !!}
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg text-[#000000]">{{ $service->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1 whitespace-wrap flex flex-wrap ">
                           {!! $service->description ?? 'We offer wide range of cars and drivers that suits your needs..' !!}
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-center text-3xl font-bold">No services found</p>
                @endforelse
            </div>
        @else
            <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No services found</div>
        @endif

        <div class="flex justify-center mt-12 lg:mt-0 lg:justify-end lg:absolute lg:top-[45px] lg:right-0 overflow-x-hidden">
            @if($home_page && $home_page->why_us_images)
                 <img class="max-w-full h-auto" src="{{ Storage::url($home_page->why_us_images[1]) }}" alt="Car illustration">
            @else
             <img class="max-w-full h-auto" src="{{ asset('images/front-car1.png') }}" alt="Car illustration">
            @endif
        </div>
    </div>
</section>