@props(['meta_keywords', 'meta_description'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
      <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="keywords" content="{{ $meta_keywords ?? '' }}">
    <meta name="description" content="{{ $meta_description ?? '' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     {{-- <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/> --}}
    <link rel="stylesheet" href="{{asset('nepali_date/nepali.date.css')}}">
    <script src="{{ asset('assets/js/nepali_date.js') }}" type="text/javascript"></script>

    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/flatpicker.css') }}" />
    <script src="{{ asset('assets/js/scroll-page.js') }}"></script>
    

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
 

    @stack('styles')

  {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
 


</head>
<body 
 x-data="{ scrollPos: {} }"
  x-init="scrollPos = $scrollAmount"
  @scroll.window="scrollPos = $scrollAmount"
>


    <x-frontend-header> </x-frontend-header>
    <main>{{ $slot }}</main>
    <x-frontend-footer> </x-frontend-footer>
    <x-flash-message postion="top-right" />

   <!-- Back to Top Button -->
<div x-data="{ isVisible: false }" 
     x-init="
         const handleScroll = () => { isVisible = window.scrollY > 200 };
         window.addEventListener('scroll', handleScroll);
         handleScroll(); // Set initial state on page load
     "
     x-show="isVisible"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform translate-y-2"
     x-transition:enter-end="opacity-100 transform translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 transform translate-y-0"
     x-transition:leave-end="opacity-0 transform translate-y-2"
     class="fixed bottom-6 right-6 z-[9998]">
    
    <button @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="bg-primary text-white p-3 rounded-md shadow-lg hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition"
            title="Back to Top">
        
        <!-- Corrected SVG Icon (Arrow Up) -->
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
        </svg>

    </button>
</div>
    @stack('scripts')
     <script src="{{ asset('assets/js/flatpicker.js') }}"><script/>
   


</body>
</html>
