<x-frontend-layout>
    
<div class="container  ">
       <div class="py-7">
         <h1 class="text-4xl font-bold  text-primary mt-7 mb-12 text-center">Privacy Policy</h1>

    <div class="privacy-policy">
     @if($term_policy->privacy_policy)
              <div class="my-privacy-policy prose max-w-none text-justify">
                     {!! $term_policy->privacy_policy !!}
              </div>
    @else 
       <div class="grid  my-24">
            <p class="text-center text-3xl font-bold">No privacy policy found</p>
            </div>   
     @endif
    </div>
       </div>
</div>
</x-frontend-layout>