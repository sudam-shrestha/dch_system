<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{asset('assets/js/jquery.js')}}"></script>

   <script src="{{ asset('assets/js/custom/auth.js') }}"></script>
   <script src="{{ asset('assets/js/custom/toast.js') }}"></script>
 {{-- <script src="https://www.google.com/recaptcha/api.js"></script> --}}
{{-- <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script> --}}
   
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-0 md:pt-6 sm:pt-0 bg-gray-100">

        <div class="w-full sm:max-w-xl mt-0 md:mt-6 p-6 sm:p-12 bg-white shadow-md overflow-hidden sm:rounded-xl">
            {{ $slot }}
        </div>

        
        <x-flash-message postion="top-right" />

        <!-- THIS IS THE NEW COMPONENT FOR JAVASCRIPT/AJAX ALERTS -->
         <div id="toast-container" class="fixed z-[9999] w-full max-w-[400px] top-4 right-4 space-y-3">
        <!-- Client-side toasts will be dynamically added here -->
    </div>

     {{-- <x-flash-message postion="top-right" /> --}}







    @stack('scripts')
 
</body>








</html>