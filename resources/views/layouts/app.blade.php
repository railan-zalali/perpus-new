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
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-slate-50 relative selection:bg-primary/30 selection:text-primary">
        <!-- Abstract Background Decoration -->
        <div class="fixed inset-0 pointer-events-none z-[-1] overflow-hidden">
            <div class="absolute -top-[20rem] -left-[10rem] w-[50rem] h-[50rem] rounded-full bg-primary/5 blur-[120px] mix-blend-multiply"></div>
            <div class="absolute top-[20rem] -right-[15rem] w-[40rem] h-[40rem] rounded-full bg-secondary/5 blur-[120px] mix-blend-multiply"></div>
        </div>

        <div class="min-h-screen relative flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white/70 backdrop-blur-xl border-b border-gray-100 sticky top-0 z-40 shadow-sm">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
