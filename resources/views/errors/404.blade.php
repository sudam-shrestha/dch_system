{{-- @extends('errors::minimal')

<x-frontend-layout>

<section class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="text-center p-8 max-w-2xl mx-auto">
        
        <!-- Illustration -->
        <div class="mb-8">
            <!-- You can use an SVG for better quality. This is a placeholder. -->
             <svg class="w-64 h-auto mx-auto" viewBox="0 0 512 334" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M479.511 324.499C469.311 297.099 448.911 274.699 422.311 262.099C405.611 254.199 386.911 251.499 368.511 254.499C338.311 259.399 313.111 278.499 299.811 304.099C298.611 306.099 295.611 306.199 294.311 304.199C282.811 285.499 261.011 272.999 236.111 272.999C204.311 272.999 176.611 289.899 164.411 316.399C163.511 318.299 160.811 318.699 159.511 316.999L137.811 288.599C136.211 286.599 133.211 286.399 131.411 288.199L108.811 309.899C102.311 283.499 82.511 262.899 57.811 253.999C22.211 241.299 0.111023 204.099 0.111023 163.399C0.111023 73.299 96.311 0.0990295 215.011 0.0990295C333.711 0.0990295 430.011 73.299 430.011 163.399C430.011 195.999 417.811 226.199 397.711 250.299C439.611 255.499 475.911 286.199 479.511 324.499Z" fill="#E0E7FF"/>
                <path d="M512 163.4C512 253.5 415.7 326.7 297 326.7C178.3 326.7 82 253.5 82 163.4C82 73.3 178.3 0.100006 297 0.100006C415.7 0.100006 512 73.3 512 163.4Z" fill="#C7D2FE"/>
                <path d="M476.3 323.3C471.9 289 440.4 261.3 400.9 261.3H193.1C153.6 261.3 122.1 289 117.7 323.3C116.8 329.1 121.3 334 127.1 334H466.9C472.7 334 477.2 329.1 476.3 323.3Z" fill="#4338CA"/>
                <circle cx="178" cy="299" r="23" fill="#6366F1"/>
                <circle cx="416" cy="299" r="23" fill="#6366F1"/>
                <path d="M370.4 125.1C358.3 107.8 325.2 100.8 297 100.8C268.8 100.8 235.7 107.8 223.6 125.1C218.7 132.5 224.2 142.2 232.8 142.2H361.2C369.8 142.2 375.3 132.5 370.4 125.1Z" fill="#FFFFFF"/>
                <path d="M344.8 178.5C344.8 190.4 335.7 200.2 324.7 200.2C313.7 200.2 304.6 190.4 304.6 178.5C304.6 166.6 313.7 156.8 324.7 156.8C335.7 156.8 344.8 166.6 344.8 178.5Z" fill="#1E1B4B"/>
                <path d="M228.4 178.5C228.4 190.4 219.3 200.2 208.3 200.2C197.3 200.2 188.2 190.4 188.2 178.5C188.2 166.6 197.3 156.8 208.3 156.8C219.3 156.8 228.4 166.6 228.4 178.5Z" fill="#1E1B4B"/>
                <path d="M123.4 104.5L145.4 153.6L167.3 104.5H123.4Z" fill="#F87171"/>
                <path d="M429.6 104.5L407.6 153.6L385.7 104.5H429.6Z" fill="#F87171"/>
            </svg>
        </div>
        
        <!-- Main Text Content -->
        <h1 class="text-6xl font-bold text-gray-800 tracking-tighter">404</h1>
        <h2 class="text-3xl md:text-4xl font-semibold text-gray-700 mt-2">Page Not Found</h2>
        
        <p class="text-lg text-gray-500 mt-6 max-w-md mx-auto">
            Oops! It seems you've taken a wrong turn. The page you are looking for doesn't exist or has been moved.
        </p>

        <!-- Action Buttons -->
        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ url()->previous() }}" class="flex items-center justify-center w-full sm:w-auto bg-white border-2 border-primary text-primary px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                Go Back
            </a>
            <a href="{{ route('home') }}" class="w-full sm:w-auto bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-dark transition duration-300 ease-in-out">
                Go to Homepage
            </a>
        </div>
        
    </div>

</section>
</html>
</x-frontend-layout> --}}

<x-frontend-layout>
    <x-error-display
        code="404"
        title="Page Not Found"
        message="Oops! It seems you've taken a wrong turn. The page you are looking for doesn't exist or has been moved."
    />
</x-frontend-layout>
