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

<body class="w-full h-dvh bg-background text-text font-inter flex overflow-x-hidden relative">

    <x-dashboard.sidebar />

    <div class="flex flex-col w-full">

        <x-dashboard.header />
        <main class="overflow-y-auto h-full max-h-full">
            {{-- <div class="mb-4">
                <x-gradient>
                    <h1 class="max-w-125 text-title-muted! text-6xl font-semibold">{{ $title }}</h1>
                </x-gradient>
            </div> --}}
            @if ($errors->any())
                <div class="mx-auto mt-4 p-5">
                    <x-error />
                </div>
            @endif
            <div class="grid-cols-1 grid gap-x-5 sm:gap-x-10 gap-y-10 p-5">
                {{ $slot }}
            </div>
        </main>
    </div>




    @vite(['resources/js/app.js'])

</body>

</html>
