<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
      <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('nepali_date/nepali.date.css')}}">
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <script src="{{ asset('js/script.js') }}"></script>


</head>
<body >
    @include('sweetalert::alert')
    <x-frontend-header> </x-frontend-header>
    <main>{{ $slot }}</main>
    <x-frontend-footer> </x-frontend-footer>
    <x-flash-message postion="top-right" />
</body>
</html>
