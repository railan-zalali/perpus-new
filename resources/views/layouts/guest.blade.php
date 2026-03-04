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
    <body class="font-sans text-gray-900 antialiased selection:bg-primary/30 selection:text-primary min-h-screen bg-slate-50 relative overflow-hidden flex items-center justify-center">
        
        <!-- Abstract Animated Background (Premium Split Screen Feel) -->
        <div class="fixed inset-0 pointer-events-none z-0">
            <!-- Left Side Deep Color -->
            <div class="absolute inset-y-0 left-0 w-1/2 bg-slate-900 lg:block hidden"></div>
            <!-- Glows -->
            <div class="absolute top-[10%] left-[10%] w-[40rem] h-[40rem] rounded-full bg-primary/20 blur-[120px] mix-blend-screen animate-pulse"></div>
            <div class="absolute bottom-[10%] right-[10%] w-[50rem] h-[50rem] rounded-full bg-blue-500/10 blur-[130px] mix-blend-multiply animate-pulse" style="animation-delay: 2s;"></div>
        </div>

        <div class="relative z-10 w-full flex min-h-screen lg:min-h-[85vh] lg:max-w-6xl xl:max-w-7xl lg:rounded-3xl lg:shadow-[0_20px_60px_-15px_rgba(0,0,0,0.3)] lg:overflow-hidden bg-white/70 lg:backdrop-blur-xl lg:border border-white/50 m-0 lg:m-8">
            
            <!-- Left Panel (Branding Canvas - hidden on mobile) -->
            <div class="hidden lg:flex w-1/2 bg-slate-900 p-12 flex-col justify-between relative overflow-hidden text-white shadow-2xl">
                <!-- Inner decoration -->
                <div class="absolute top-0 left-0 w-full h-full">
                    <div class="absolute -top-32 -left-32 w-96 h-96 bg-primary/40 rounded-full blur-[100px] mix-blend-screen opacity-70"></div>
                    <div class="absolute bottom-10 right-10 w-64 h-64 bg-indigo-500/30 rounded-full blur-[80px] mix-blend-screen opacity-70"></div>
                </div>

                <div class="relative z-10">
                    <div class="inline-flex items-center justify-center p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 shadow-2xl mb-8 group hover:scale-110 transition-transform duration-500">
                        <x-application-logo class="w-12 h-12 text-white fill-current" />
                    </div>
                    <h1 class="text-5xl font-extrabold tracking-tight leading-tight mb-6 bg-clip-text text-transparent bg-gradient-to-br from-white to-slate-400">
                        Sistem Informasi<br>Perpustakaan<br>Eksklusif.
                    </h1>
                    <p class="text-lg text-slate-300 font-medium max-w-sm leading-relaxed">
                        Gerbang utama menuju lautan ilmu pengetahuan. Kelola koleksi, pinjam buku, dan tingkatkan budaya literasi sekolah dengan teknologi modern.
                    </p>
                </div>

                <div class="relative z-10 flex items-center gap-4 text-sm font-semibold text-slate-400">
                    <div class="flex -space-x-3">
                        <img class="w-10 h-10 rounded-full border-2 border-slate-900 object-cover" src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" alt="User">
                        <img class="w-10 h-10 rounded-full border-2 border-slate-900 object-cover" src="https://ui-avatars.com/api/?name=Siswa&background=166534&color=fff" alt="User">
                        <div class="w-10 h-10 rounded-full border-2 border-slate-900 bg-slate-800 flex items-center justify-center text-xs text-white shadow-sm">+99</div>
                    </div>
                    <span>Bergabunglah dengan ratusan pembaca lainnya.</span>
                </div>
            </div>

            <!-- Right Panel (Form Area) -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-16 lg:p-20 bg-white/60 lg:bg-transparent backdrop-blur-3xl lg:backdrop-blur-none relative">
                <!-- Mobile Logo (shown only on small screens) -->
                <div class="absolute top-8 left-8 lg:hidden">
                    <x-application-logo class="w-10 h-10 text-primary" />
                </div>
                
                <div class="w-full max-w-md relative z-10">
                    {{ $slot }}
                </div>
            </div>

        </div>
    </body>
</html>
