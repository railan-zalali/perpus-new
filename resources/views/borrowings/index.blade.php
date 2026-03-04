<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Transaksi Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                @if(session('success'))
                    <div class="m-6 mb-0 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl relative flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="m-6 mb-0 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl relative flex items-center gap-3">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-medium text-sm">{{ session('error') }}</span>
                    </div>
                @endif

                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Daftar Peminjaman Buku
                    </h3>
                    <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3 w-full sm:w-auto">
                        <form action="{{ route('borrowings.index') }}" method="GET" class="flex w-full sm:w-auto relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama anggota atau buku..." class="pl-10 w-full sm:w-72 border-gray-300 focus:border-primary focus:ring-primary rounded-lg shadow-sm text-sm py-2">
                            <button type="submit" class="ml-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300">Cari</button>
                        </form>
                        <a href="{{ route('borrowings.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-primary/90 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary min-w-max">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            Catat Pinjaman Baru
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white border-b border-gray-100">
                                <th class="p-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center w-16">ID</th>
                                <th class="p-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Anggota & Buku</th>
                                <th class="p-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Timeline</th>
                                <th class="p-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="p-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right pr-6">Aksi & Denda</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($borrowings as $index => $borrowing)
                                <tr class="hover:bg-gray-50/50 transition-colors group">
                                    <td class="p-4 text-center text-sm font-mono text-gray-500">#{{ $borrowing->id }}</td>
                                    <td class="p-4">
                                        <div class="flex flex-col">
                                            <div class="text-sm font-bold text-gray-900 flex items-center gap-1.5">
                                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                {{ optional($borrowing->user)->name }}
                                                <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ optional($borrowing->user)->hasRole('guru') ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                                                    {{ optional($borrowing->user)->hasRole('guru') ? 'Guru' : 'Siswa' }}
                                                </span>
                                            </div>
                                            <div class="text-xs text-gray-600 mt-1.5 flex items-center gap-1.5">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                <span class="font-semibold text-gray-800">{{ optional($borrowing->book)->title }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="text-xs space-y-1">
                                            <div class="flex items-center gap-2">
                                                <span class="text-gray-400 w-16">Pinjam:</span>
                                                <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-gray-400 w-16">Tenggat:</span>
                                                <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y') }}</span>
                                            </div>
                                            @if($borrowing->return_date)
                                            <div class="flex items-center gap-2">
                                                <span class="text-green-500 w-16">Kembali:</span>
                                                <span class="font-bold text-green-600">{{ \Carbon\Carbon::parse($borrowing->return_date)->format('d M Y') }}</span>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        @if($borrowing->status === 'Dipinjam')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Dipinjam
                                            </span>
                                        @elseif($borrowing->status === 'Terlambat')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/10">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span> Terlambat
                                            </span>
                                        @elseif($borrowing->status === 'Dikembalikan')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Dikembalikan
                                            </span>
                                        @elseif($borrowing->status === 'Menunggu Persetujuan')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-50 text-yellow-800 ring-1 ring-inset ring-yellow-600/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 animate-pulse"></span> Menunggu
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-gray-50 text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-right pr-6">
                                        <!-- Actions Container -->
                                        <div class="flex flex-col items-end gap-2">
                                            @if($borrowing->status === 'Menunggu Persetujuan')
                                                <div class="flex items-center gap-2">
                                                    <form action="{{ route('borrowings.approve', $borrowing->id) }}" method="POST" onsubmit="return confirm('Tindakan ini akan mengurangi stok buku dan memindahkan status menjadi Dipinjam. Lanjutkan?');">
                                                        @csrf
                                                        <button type="submit" class="px-2.5 py-1.5 bg-green-500 text-white text-xs font-bold rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-green-500 transition shadow-sm" aria-label="Setujui pinjaman">
                                                            Setujui
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('borrowings.reject', $borrowing->id) }}" method="POST" onsubmit="return confirm('Tolak permintaan pinjaman ini?');">
                                                        @csrf
                                                        <button type="submit" class="px-2.5 py-1.5 bg-red-50 text-red-700 text-xs font-bold rounded-md hover:bg-red-100 border border-red-200 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-red-500 transition" aria-label="Tolak pinjaman">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @elseif(in_array($borrowing->status, ['Dipinjam', 'Terlambat']))
                                                <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku?');">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-secondary text-white text-xs font-bold rounded-md hover:bg-secondary/90 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-secondary transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                                                        Proses Kembali
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 text-xs font-semibold uppercase tracking-wider bg-gray-50 px-2 py-1 rounded">Selesai</span>
                                            @endif

                                            <!-- Fine Display -->
                                            <div class="mt-1">
                                                @if($borrowing->fine > 0)
                                                    <span class="inline-flex items-center gap-1 text-red-600 font-bold text-xs bg-red-50 px-2.5 py-1 rounded-md border border-red-100">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        Denda Rp {{ number_format($borrowing->fine, 0, ',', '.') }}
                                                    </span>
                                                @else
                                                    <span class="text-xs text-gray-400 font-semibold px-2">Tanpa Denda</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-12 text-center">
                                        <div class="inline-flex flex-col items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            <p class="text-sm">Tidak ada transaksi yang cocok ditemukan.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($borrowings->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-white">
                    {{ $borrowings->links() }}
                </div>
                @endif
                
            </div>
        </div>
    </div>
</x-app-layout>
