@props(['faqs'])
<div id="faq-skeleton">
  @include('frontend.partials.faq-skeleton')
</div>


<section id="faq-content" style="display: none;" class="container  py-10 selection:bg-[var(--primary)] selection:text-white">
  <h2 class="font-bold text-[32px] text-[#000000] text-center my-10">Frequently Asked <span
      class="text-primary">Questions</span></h2>

 @forelse ($faqs as $faq)
    <div x-data="{
    items: [
      {title: '{{ $faq->question }}',body: '{{ $faq->answer }}'},
      
    ],
    activeItem: null,
    selectItem(item) {
      this.activeItem = this.activeItem === item ? null : item;
    }
  }" class="max-w-6xl mx-auto px-4  sm:px-6 lg:px-8 my-4">
    <template x-for="item in items" :key="item.title">
      <div class="mb-3 rounded-lg border  shadow-sm">
        <!-- Header -->
        <div @click="selectItem(item)"
          class="py-3 px-5 bg-gray-50 hover:bg-primary cursor-pointer transition-all flex justify-between items-center">
          <span class=" text-[#000000] font-semibold text-[15px]  md:text-[17px]" x-text="item.title"></span>
          <svg class="w-5 h-5 text-gray-600 transition-transform duration-300"
            :class="{'rotate-90': activeItem === item}" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </div>

        <!-- Body -->
        <div x-show="activeItem === item" x-transition:enter="transition ease-out duration-300"
          x-transition:enter-start="opacity-0 max-h-0" x-transition:enter-end="opacity-100 max-h-96"
          x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 max-h-96"
          x-transition:leave-end="opacity-0 " class="px-5 py-4 bg-white text-gray-700 text-sm " x-text="item.body">
        </div>
      </div>
    </template>

  </div>
 @empty
   <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No faqs found</div>
 @endforelse
</section>