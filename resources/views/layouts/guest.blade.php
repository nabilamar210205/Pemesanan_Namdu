<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login - Namdu Coffee</title>
        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('logo_namdu.png') }}">
        
        <!-- Tailwind & JS -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans antialiased text-gray-800">
        <div class="min-h-screen coffee-gradient flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            
            <!-- Logo Header -->
            <div class="flex flex-col items-center mb-6">
                <a href="/">
                    <img src="{{ asset('logo_namdu.png') }}" alt="Logo Namdu" class="w-24 h-24 object-contain bg-white/5 p-1 rounded-2xl border border-white/10 shadow-lg shadow-black/35 hover:scale-105 transition duration-200">
                </a>
                <h1 class="text-xl font-bold tracking-widest text-[#7A0C16] leading-none uppercase mt-4">NAMDU COFFEE</h1>
                <span class="text-[10px] text-gray-600 mt-1 uppercase tracking-widest font-semibold">MANAGEMENT PORTAL</span>
            </div>

            <!-- Glassmorphic Form Container -->
            <div class="w-full sm:max-w-md px-6 py-6 glass-panel rounded-3xl shadow-2xl relative overflow-hidden">
                <div class="absolute -top-12 -right-12 w-24 h-24 bg-[#E2B276]/5 rounded-full blur-2xl"></div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
