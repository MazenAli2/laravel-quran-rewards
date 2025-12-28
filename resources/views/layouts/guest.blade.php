<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>مكافآت القرآن</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-teal-700 relative overflow-hidden">
            <div class="absolute top-6 right-6 z-10">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-white/80 hover:text-amber-400 transition-all duration-300 group">
                    <span class="text-sm font-medium">العودة للرئيسية</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>

            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
                </svg>
            </div>

            <div class="mb-6 z-10 animate-fade-in-up">
                <a href="/" class="flex flex-col items-center gap-2">
                    <div class="w-16 h-16 bg-amber-400 rounded-full flex items-center justify-center text-teal-800 font-bold text-3xl shadow-lg">
                        Q
                    </div>
                    <span class="text-amber-400 font-bold text-3xl tracking-wide shadow-black drop-shadow-md">مكافآت القرآن</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-2xl overflow-hidden sm:rounded-2xl z-10 animate-fade-in-up" style="animation-delay: 0.1s;">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
