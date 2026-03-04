<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 border-b pb-4">
                    <h3 class="text-lg font-bold mb-4 sm:mb-0">Daftar Laporan</h3>
                    <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                        <a href="{{ route('reports.index', ['status' => 'Menunggu Persetujuan']) }}" class="px-3 py-2 text-sm {{ $status === 'Menunggu Persetujuan' ? 'bg-yellow-500 text-white' : 'bg-gray-200 text-gray-700' }} rounded-md hover:opacity-90 transition">Menunggu Persetujuan</a>
                        <a href="{{ route('reports.index', ['status' => 'Dipinjam']) }}" class="px-3 py-2 text-sm {{ $status === 'Dipinjam' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700' }} rounded-md hover:opacity-90 transition">Sedang Dipinjam</a>
                        <a href="{{ route('reports.index', ['status' => 'Terlambat']) }}" class="px-3 py-2 text-sm {{ $status === 'Terlambat' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-md hover:opacity-90 transition">Terlambat</a>
                        <a href="{{ route('reports.index', ['status' => 'Dikembalikan']) }}" class="px-3 py-2 text-sm {{ $status === 'Dikembalikan' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-md hover:opacity-90 transition">Dikembalikan</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-4 rounded-tl-lg text-sm font-semibold text-gray-700 uppercase tracking-wider">No</th>
                                <th class="p-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Peminjam</th>
                                <th class="p-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Buku</th>
                                <th class="p-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Tgl Pinjam</th>
                                <th class="p-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Jatuh Tempo</th>
                                <th class="p-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Denda</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($borrowings as $index => $borrowing)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4">{{ $borrowings->firstItem() + $index }}</td>
                                    <td class="p-4">{{ optional($borrowing->user)->name }}</td>
                                    <td class="p-4">{{ optional($borrowing->book)->title }}</td>
                                    <td class="p-4">{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d/m/Y') }}</td>
                                    <td class="p-4">{{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}</td>
                                    <td class="p-4 font-bold text-red-600">Rp {{ number_format($borrowing->fine, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-gray-500">Tidak ada data untuk status "{{ $status }}".</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $borrowings->links() }}
                </div>
                <div class="mt-6 flex justify-end">
                    <button onclick="window.print()" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition">
                        Cetak Laporan
                    </button>
                </div>
                <!-- CSS to hide non-printable elements -->
                <style>
                    @media print {
                        nav, header, .flex.space-x-2, button, .mt-4 { display: none !important; }
                        body { background: white; }
                        .shadow-sm { box-shadow: none !important; border: 0 !important;}
                        .max-w-7xl { max-width: 100% !important; margin: 0; padding: 0;}
                        .bg-white { padding: 0 !important; }
                    }
                </style>
            </div>
        </div>
    </div>
</x-app-layout>
