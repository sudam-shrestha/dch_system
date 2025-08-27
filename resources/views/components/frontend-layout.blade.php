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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    {{-- <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/> --}}
    <link rel="stylesheet" href="{{ asset('nepali_date/nepali.date.css') }}">
    <script src="{{ asset('assets/js/nepali_date.js') }}" type="text/javascript"></script>

    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/flatpicker.css') }}" />
    <script src="{{ asset('assets/js/scroll-page.js') }}"></script>

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
     <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>


    @stack('styles')

    {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
</head>

<body x-data="{ scrollPos: {} }" x-init="scrollPos = $scrollAmount" @scroll.window="scrollPos = $scrollAmount">
    @include('sweetalert::alert')
    <x-frontend-header> </x-frontend-header>
    <main>{{ $slot }}</main>
    <x-frontend-footer></x-frontend-footer>
    <x-flash-message position="top-right" />

    <!-- Back to Top Button -->
    <div id="back-to-top" class="fixed bottom-6 right-6 z-[9998] hidden">
        <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                class="bg-primary text-white p-3 rounded-md shadow-lg hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[var(--primary)] focus:ring-offset-2 transition"
                title="Back to Top">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
            </svg>
        </button>
    </div>

    {{-- <div id="global-loader-container">
    <div class="loader-content">
        <!-- You can use an SVG for a crisp, scalable icon -->
        <svg class="loader-car" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
            <path fill="#FFC107" d="M192 32c0 17.7 14.3 32 32 32h64c17.7 0 32-14.3 32-32s-14.3-32-32-32h-64c-17.7 0-32 14.3-32 32zM48 192c-26.5 0-48 21.5-48 48v96c0 26.5 21.5 48 48 48h32v-80c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v80h160v-80c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v80h32c26.5 0 48-21.5 48-48v-96c0-26.5-21.5-48-48-48H48zM80 432c-26.5 0-48 21.5-48 48s21.5 48 48 48s48-21.5 48-48s-21.5-48-48-48zm352 0c-26.5 0-48 21.5-48 48s21.5 48 48 48s48-21.5 48-48s-21.5-48-48-48zM432 128H80c-17.7 0-32 14.3-32 32v64H464v-64c0-17.7-14.3-32-32-32z"/>
        </svg>
        <div class="loader-road">
            <div class="road-lines"></div>
        </div>
        <p class="loader-text">Searching for Cabs...</p>
    </div>
</div> --}}

  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="{{ asset('assets/js/nepali_date.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/js/flatpicker.js') }}"></script>
    <script src="{{ asset('assets/js/scroll-page.js') }}"></script>
    <script src="{{ asset('assets/js/custom/toast.js') }}"></script>
    <script>
        $(document).ready(function () {
            $(window).on('scroll', function () {
                if (window.scrollY > 200) {
                    $('#back-to-top').removeClass('hidden');
                } else {
                    $('#back-to-top').addClass('hidden');
                }
            });
        });
        // Make sure jQuery is loaded before this script
$(function() {

    // Create a global loader object
    window.loader = {
        show: function(message) {
            // Use flex display to show and center
            $('#global-loader-container').css('display', 'flex'); 
          
            // Set default message if not provided
            const defaultMessage = "Searching for Cabs...";
            
            if (message) {
                $('.loader-text').text(message);
            } else {
                $('.loader-text').text(defaultMessage);
            }
            // Use opacity for a smooth fade-in
            $('#global-loader-container').stop().animate({ opacity: 1 }, 300);
        },
        hide: function() {
            $('#global-loader-container').stop().animate({ opacity: 0 }, 300, function() {
                // Once faded out, hide it completely
                $(this).css('display', 'none');
            });
        }
    };

    // ====================================================================
    //  AUTOMATIC AJAX LOADER
    //  This is the magic part! The loader will automatically show
    //  and hide for any AJAX request made with jQuery.
    // ====================================================================
    $(document).on({
        ajaxStart: function() {
            // You can pass a default message for all AJAX calls
            window.loader.show("Processing your request...");
        },
        ajaxStop: function() {
            window.loader.hide();
        }
    });

});
     document.addEventListener('profileUpdated', function (event) {
                const { name, profilePictureUrl } = event.detail;

                // Find the header elements by their new IDs
                const headerPic = document.getElementById('header-profile-picture');
                const headerName = document.getElementById('header-user-name');

                // Update the name if it exists in the event detail
                if (headerName && name) {
                    headerName.textContent = name;
                }

                // Update the profile picture src if it exists in the event detail
                if (headerPic && profilePictureUrl) {
                    headerPic.src = profilePictureUrl;
                }
            });
   
    
    </script>
    {{-- <script type="text/javascript">
            $(function () {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
            });
        </script> --}}
    @stack('scripts')
    <script src="{{ asset('assets/js/flatpicker.js') }}"></script>
</body>

</html>
