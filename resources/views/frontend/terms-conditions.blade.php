<x-frontend-layout>
    
<div class="container px-2 sm:px-4 lg:px-8">
    <div class="py-5 sm:py-7">
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-primary mt-5 sm:mt-7 mb-8 sm:mb-12 text-center">Terms and Conditions</h1>
        <div class="term-policy">
            @if($term_policy && $term_policy->terms_and_conditions)
                <div class="my-term-policy prose prose-sm sm:prose-base max-w-none text-left sm:text-justify overflow-x-hidden">
                    {!! $term_policy->terms_and_conditions !!}
                </div>
            @else
                <div class="max-w-6xl mx-auto px-2 sm:px-4 lg:px-8 text-xl sm:text-2xl md:text-3xl font-bold text-center my-12 sm:my-16 lg:my-24">
                    No terms and conditions found
                </div>
            @endif
        </div>
    </div>
</div>
</x-frontend-layout>