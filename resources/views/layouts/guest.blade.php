<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#0F172A] antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-sky-airy px-4">
            <div class="w-full sm:max-w-md mt-6 px-10 py-12 bg-white/95 backdrop-blur-sm border border-[#E2EEF9] shadow-[0_12px_36px_rgba(14,116,204,0.08)] overflow-hidden sm:rounded-2xl text-center">
                <div class="flex justify-center items-center mb-6">
                    <div class="w-10 h-10 bg-[#111827] text-white rounded-xl flex items-center justify-center font-bold text-xl mr-3 shadow-sm">
                        E<span class="text-[#3B82F6]">.</span>
                    </div>
                    <span class="text-2xl font-bold text-[#0F172A]">EkstraKita</span>
                </div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
