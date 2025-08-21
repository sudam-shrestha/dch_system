<x-frontend-layout>
    
<div class="container  ">
       <div class="py-7">
         <h1 class="text-4xl font-bold  text-primary mt-7 mb-12 text-center">Terms and Conditions</h1>

    <p class="term-policy">
      @if($term_policy && $term_policy->terms_and_conditions)
        
              <div class="my-term-policy prose max-w-none text-justify">
                     {!! $term_policy->terms_and_conditions !!}
              </div>
       @else 
       <div class="grid  my-24">
            <p class="text-center !text-3xl !font-bold">No terms and conditions found</p>
            </div>
     @endif
    </p>
       </div>
</div>
</x-frontend-layout>