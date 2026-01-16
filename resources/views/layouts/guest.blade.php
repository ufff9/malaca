<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Malaca Tour') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-cover bg-center bg-no-repeat"
        style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1506929113675-b55f9d3bb36a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">

        <div class="mb-4 transition-transform duration-500 hover:scale-110">
            <a href="/" class="flex flex-col items-center group">
                <span class="text-4xl font-black text-white tracking-tighter drop-shadow-lg">
                    MALACA <span class="text-indigo-400">TOUR</span>
                </span>
                <div class="h-1 w-0 group-hover:w-full bg-indigo-400 transition-all duration-300"></div>
                <span class="text-white text-xs mt-1 uppercase tracking-[0.3em] font-light opacity-80">Premium
                    Travel</span>
            </a>
        </div>

        <div
            class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white/95 backdrop-blur-md shadow-[0_20px_50px_rgba(0,0,0,0.3)] overflow-hidden sm:rounded-2xl border border-white/20">
            {{ $slot }}
        </div>

        <div class="mt-8 text-white/60 text-xs">
            &copy; {{ date('Y') }} Malaca Tour & Travel. All rights reserved.
        </div>
    </div>
</body>

</html>
