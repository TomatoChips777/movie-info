<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <video autoplay loop muted playsinline class="fixed inset-0 w-full h-full object-cover z-0">
            <source src="storage/assets/bg/tiny_fire.mp4" type="video/mp4">
        </video>
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10">
            <div class="text-center mb-8">
                <h1 class="text-8xl md:text-9xl font-black text-white mb-4 tracking-tight" style="text-shadow: 4px 4px 8px rgba(0,0,0,0.8), 0 0 20px rgba(255,0,0,0.5); font-family: 'Arial Black', sans-serif; letter-spacing: -0.02em;">LARAFLIX</h1>
                <p class="text-2xl md:text-3xl text-white font-semibold opacity-90" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">Movie Information System (Group 2)</p>
                <p class="text-sm text-white/90" style="text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.8); font-weight: 300; font-family: 'Arial', sans-serif; font-size: 14px;">Web Development Training on <br>
                <div class="flex justify-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/36/Logo.min.svg/2560px-Logo.min.svg.png" alt="Laravel" class="w-10 h-10">
                </div>
            </div>

            <div class="w-full sm:max-w-md mt-6 pl-8 pr-8 py-8 bg-black/80 backdrop-blur-md shadow-2xl overflow-hidden sm:rounded-xl">
                <div class="bg-white/10 p-8 rounded-lg">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
