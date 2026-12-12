<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $titleRes = "Halaman $title | " . env('APP_NAME');
    @endphp
    <title>{{ $titleRes }}</title>
    <meta name="description" content="{{ $titleRes }}">
    <meta property="og:title" content="{{ $titleRes }}">
    <meta property="og:description" content="{{ $titleRes }}">

    @fonts

    @vite(['resources/css/app.css'])

</head>

<body class="w-full h-dvh bg-background font-inter overflow-x-hidden!">

    <x-landing-page.header />

    {{ $slot }}


    @vite(['resources/js/app.js'])

    <div class="space"></div>
</body>

</html>
