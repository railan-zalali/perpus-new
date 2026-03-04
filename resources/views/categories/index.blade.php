<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Kategori Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Daftar Kategori</h3>
                    <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-primary/90 transition">
                        Tambah Kategori
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-4 rounded-tl-lg text-sm font-semibold text-gray-700 uppercase tracking-wider">No</th>
                                <th class="p-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Nama Kategori</th>
                                <th class="p-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Slug</th>
                                <th class="p-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Jumlah Buku</th>
                                <th class="p-4 rounded-tr-lg text-sm font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($categories as $index => $category)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4">{{ $categories->firstItem() + $index }}</td>
                                    <td class="p-4">{{ $category->name }}</td>
                                    <td class="p-4">{{ $category->slug }}</td>
                                    <td class="p-4">{{ $category->books_count }}</td>
                                    <td class="p-4 flex space-x-2">
                                        <a href="{{ route('categories.edit', $category->id) }}" class="text-secondary hover:underline">Edit</a>
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-4 text-center text-gray-500">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
