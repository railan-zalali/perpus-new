<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 tracking-tight">
            {{ __('Dasbor Admin & Pustakawan') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Welcome Banner (Premium Edition) -->
            <div class="relative overflow-hidden rounded-3xl bg-slate-900 text-white shadow-2xl shadow-primary/20">
                <!-- Abstract Glow -->
                <div class="absolute -top-32 -left-32 w-96 h-96 bg-primary/30 rounded-full blur-3xl mix-blend-screen opacity-70 animate-pulse"></div>
                <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-blue-500/30 rounded-full blur-3xl mix-blend-screen opacity-70 animate-pulse" style="animation-delay: 2s;"></div>
                
                <div class="relative z-10 p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8 backdrop-blur-sm bg-slate-900/40">
                    <div class="text-center md:text-left">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-semibold tracking-wide text-white/90 mb-4 backdrop-blur-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span> Sistem Perpustakaan Aktif
                        </span>
                        <h3 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4 bg-clip-text text-transparent bg-gradient-to-r from-white via-slate-100 to-slate-400">
                            Selamat Datang, {{ auth()->user()->name }}
                        </h3>
                        <p class="text-slate-300 text-lg max-w-xl font-medium leading-relaxed">
                            Pantau aktivitas perpustakaan, kelola koleksi buku dengan mudah, dan wujudkan visi literasi sekolah yang unggul hari ini.
                        </p>
                    </div>

                    <div class="hidden lg:block shrink-0 relative group">
                        <div class="absolute inset-0 bg-gradient-to-tr from-primary to-blue-500 blur-2xl opacity-40 group-hover:opacity-60 transition duration-500 rounded-full"></div>
                        <div class="relative w-40 h-40 bg-white/10 backdrop-blur-xl border border-white/20 rounded-full flex items-center justify-center transform group-hover:scale-105 group-hover:rotate-3 transition-all duration-500 shadow-xl">
                            <svg class="w-20 h-20 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Grid (Glassmorphism Edition) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="group relative bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300 overflow-hidden text-left flex flex-col justify-between h-full">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-full blur-2xl -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-primary/10 to-primary/5 text-primary ring-1 ring-primary/10 shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-green-600 bg-green-50 px-2.5 py-1 rounded-full">+12%</span>
                    </div>
                    <div>
                        <h4 class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $stats['total_books'] }}</h4>
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mt-1">Total Buku</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="group relative bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300 overflow-hidden text-left flex flex-col justify-between h-full">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-secondary/5 rounded-full blur-2xl -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-secondary/10 to-secondary/5 text-secondary ring-1 ring-secondary/10 shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $stats['total_members'] }}</h4>
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mt-1">Total Anggota</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="group relative bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300 overflow-hidden text-left flex flex-col justify-between h-full">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-500/5 rounded-full blur-2xl -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-yellow-500/10 to-yellow-500/5 text-yellow-600 ring-1 ring-yellow-500/10 shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $stats['borrowed'] }}</h4>
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mt-1">Sedang Dipinjam</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="group relative bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300 overflow-hidden text-left flex flex-col justify-between h-full">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-red-500/5 rounded-full blur-2xl -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-red-500/10 to-red-500/5 text-red-600 ring-1 ring-red-500/10 shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                         @if($stats['overdue'] > 0)
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-red-600 bg-red-50 px-2.5 py-1 rounded-full animate-pulse border border-red-100">Cek Segera</span>
                         @endif
                    </div>
                    <div>
                        <h4 class="text-4xl font-extrabold text-slate-800 tracking-tight">{{ $stats['overdue'] }}</h4>
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mt-1">Lewat Jatuh Tempo</p>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-slate-200/60 shadow-sm overflow-hidden p-2">
                <div class="p-6 md:px-8 border-b border-slate-100/50 flex flex-col justify-between items-start">
                    <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2 tracking-tight">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        Statistik Peminjaman Tahunan
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">Tren peminjaman buku sepanjang tahun {{ date('Y') }}</p>
                </div>
                <div class="p-6 md:p-8">
                    <div class="relative h-80 w-full">
                        <canvas id="borrowChart"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('borrowChart').getContext('2d');
            const chartData = @json(array_values($chartData));
            
            // Premium Chart Design
            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
            Chart.defaults.color = '#94a3b8'; // slate-400
            
            // Create Gradient for bar
            let gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(22, 101, 52, 0.9)');   // Primary
            gradient.addColorStop(1, 'rgba(22, 101, 52, 0.2)');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                    datasets: [{
                        label: ' Peminjaman',
                        data: chartData,
                        backgroundColor: gradient,
                        hoverBackgroundColor: 'rgba(22, 101, 52, 1)',
                        borderColor: '#166534',
                        borderWidth: 0,
                        borderRadius: 8,
                        borderSkipped: false,
                        barPercentage: 0.5,
                        categoryPercentage: 0.8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)', // slate-900
                            titleFont: { size: 14, family: "'Plus Jakarta Sans', sans-serif", weight: 'bold' },
                            bodyFont: { size: 14, family: "'Plus Jakarta Sans', sans-serif", weight: '600' },
                            padding: 16,
                            cornerRadius: 12,
                            displayColors: false,
                            yAlign: 'bottom',
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + ' Transaksi';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f5f9', // slate-100
                                drawBorder: false,
                                borderDash: [5, 5]
                            },
                            ticks: { 
                                stepSize: 1,
                                padding: 12,
                                font: { weight: '600' }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                padding: 12,
                                font: { weight: '600' }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                }
            });
        });
    </script>
</x-app-layout>
