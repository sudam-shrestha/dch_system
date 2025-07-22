<x-frontend-layout>
    
<div class="container  ">
       <div class="py-7">
         <h1 class="text-4xl font-bold  text-primary mt-7 mb-12 text-center">Privacy Policy</h1>

    <p class="text-justify ">
     @if($term_policy->privacy_policy)
              {!! $term_policy->privacy_policy !!}
    @else 
       <div class="grid  my-24">
            <p class="text-center text-3xl font-bold">No privacy policy found</p>
            </div>
     @endif
    </p>
       </div>
</div>
</x-frontend-layout>