<x-frontend-layout>
    
<div class="container  ">
       <div class="py-7">
         <h1 class="text-4xl font-bold  text-primary mt-7 mb-12 text-center">Privacy Policy</h1>

    <div class="privacy-policy">
     @if($term_policy && $term_policy->privacy_policy)
              <div class="my-privacy-policy prose max-w-none text-justify">
                     {!! $term_policy->privacy_policy !!}
              </div>
    @else 
       <div class="grid  my-24">
             <div class="max-w-6xl mx-auto px-4 text-3xl font-bold text-center sm:px-6 lg:px-8 my-16 lg:my-24">No privacy and policy found</div>
            </div>
     @endif
    </div>
       </div>
</div>
</x-frontend-layout>