<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 tracking-tight">
            {{ __('Dasbor Anggota Perpustakaan') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Welcome Banner (Premium Edition) -->
            <div class="relative overflow-hidden rounded-3xl bg-secondary text-white shadow-2xl shadow-secondary/20">
                <!-- Abstract Glow -->
                <div class="absolute -top-32 -left-32 w-96 h-96 bg-primary/30 rounded-full blur-3xl mix-blend-screen opacity-70 animate-pulse"></div>
                <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-blue-400/30 rounded-full blur-3xl mix-blend-screen opacity-70 animate-pulse" style="animation-delay: 2s;"></div>
                
                <div class="relative z-10 p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8 backdrop-blur-sm bg-secondary/80">
                    <div class="text-center md:text-left">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-semibold tracking-wide text-white/90 mb-4 backdrop-blur-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span> Member Aktif
                        </span>
                        <h3 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4 text-white">
                            Halo, {{ auth()->user()->name }} 👋
                        </h3>
                        <p class="text-secondary-100 text-lg max-w-xl font-medium leading-relaxed opacity-90">
                            Jelajahi koleksi buku terbaru kami, pinjam buku favoritmu, dan tingkatkan literasimu setiap hari.
                        </p>
                        <div class="mt-6">
                             <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-secondary font-bold rounded-xl hover:bg-slate-50 hover:scale-105 transition-all duration-300 shadow-lg shadow-white/10">
                                Cari Buku Sekarang
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="hidden lg:block shrink-0 relative group">
                        <div class="absolute inset-0 bg-gradient-to-tr from-blue-300 to-indigo-500 blur-2xl opacity-40 group-hover:opacity-60 transition duration-500 rounded-full"></div>
                        <div class="relative w-40 h-40 bg-white/10 backdrop-blur-xl border border-white/20 rounded-full flex items-center justify-center transform group-hover:scale-105 group-hover:-rotate-3 transition-all duration-500 shadow-xl">
                            <svg class="w-20 h-20 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Grid (Glassmorphism Edition) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="group relative bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300 overflow-hidden text-left flex flex-col justify-between h-full">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-500/5 rounded-full blur-2xl -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-yellow-500/10 to-yellow-500/5 text-yellow-600 ring-1 ring-yellow-500/10 shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 9h-6l3-9zm0 0v-4"></path></svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $stats['pending_requests'] }}</h4>
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mt-1">Status Menunggu</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="group relative bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300 overflow-hidden text-left flex flex-col justify-between h-full">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-full blur-2xl -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-primary/10 to-primary/5 text-primary ring-1 ring-primary/10 shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $stats['active_borrows'] }}</h4>
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mt-1">Sedang Dipinjam</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="group relative bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300 overflow-hidden text-left flex flex-col justify-between h-full">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-secondary/5 rounded-full blur-2xl -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-secondary/10 to-secondary/5 text-secondary ring-1 ring-secondary/10 shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $stats['total_history'] }}</h4>
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mt-1">Total Riwayat</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="group relative bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300 overflow-hidden text-left flex flex-col justify-between h-full">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-red-500/5 rounded-full blur-2xl -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-red-500/10 to-red-500/5 text-red-600 ring-1 ring-red-500/10 shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ number_format($stats['total_fines'], 0, ',', '.') }}</h4>
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mt-1">Total Denda (Rp)</p>
                    </div>
                </div>
            </div>

            <!-- Enhanced Historical Table -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 shadow-sm overflow-hidden">
                <div class="p-6 md:px-8 border-b border-slate-100/50 flex justify-between items-center bg-slate-50/50">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2 tracking-tight">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Catatan Peminjaman Anda
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">Buku yang sedang atau pernah Anda pinjam sebelumnya.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white border-b border-slate-100">
                                <th class="p-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Koleksi Buku</th>
                                <th class="p-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Masa Pinjam</th>
                                <th class="p-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Status / Denda</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white/50">
                            @forelse($borrowings as $borrowing)
                                <tr class="hover:bg-slate-50/80 transition-colors group">
                                    <td class="p-5">
                                        <div class="flex items-center gap-4">
                                            @if(optional($borrowing->book)->cover_image)
                                                <img src="{{ Storage::url($borrowing->book->cover_image) }}" alt="Cover" class="w-12 h-16 object-cover rounded-md shadow-sm border border-slate-200 transition-transform group-hover:scale-105">
                                            @else
                                                <div class="w-12 h-16 bg-slate-100/80 rounded-md border border-slate-200 flex items-center justify-center text-slate-400 transition-transform group-hover:scale-105">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="text-sm font-bold text-slate-900 group-hover:text-primary transition-colors leading-tight">{{ optional($borrowing->book)->title }}</div>
                                                <div class="text-xs font-medium text-slate-500 mt-1">{{ optional($borrowing->book)->author }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-5">
                                        <div class="flex flex-col gap-1.5 text-sm">
                                            <div class="flex items-center gap-2">
                                                <span class="text-slate-400 font-medium">Dari:</span>
                                                <span class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-slate-400 font-medium">Tenggat:</span>
                                                <span class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-5">
                                        <div class="flex flex-col items-start gap-2">
                                            @if($borrowing->status === 'Dipinjam')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Dipinjam
                                                </span>
                                            @elseif($borrowing->status === 'Terlambat')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/10 shadow-sm shadow-red-100">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span> Terlambat
                                                </span>
                                            @elseif($borrowing->status === 'Dikembalikan')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Dikembalikan
                                                </span>
                                            @elseif($borrowing->status === 'Menunggu Persetujuan')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-yellow-50 text-yellow-800 ring-1 ring-inset ring-yellow-600/20">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 animate-pulse"></span> Menunggu
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/10">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Ditolak
                                                </span>
                                            @endif
                                            
                                            @if($borrowing->fine > 0)
                                                <div class="text-xs font-extrabold text-red-600 drop-shadow-sm flex items-center gap-1 mt-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    Denda: Rp {{ number_format($borrowing->fine, 0, ',', '.') }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-16 text-center">
                                        <div class="inline-flex flex-col items-center justify-center text-slate-400">
                                            <svg class="w-16 h-16 mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            <p class="text-base font-medium text-slate-600">Belum ada riwayat peminjaman.</p>
                                            <p class="text-sm mt-1">Pinjam buku pertamamu melalui <a href="{{ route('books.index') }}" class="text-primary hover:underline font-bold">Katalog Buku</a>.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
