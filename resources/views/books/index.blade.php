<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 tracking-tight">
            {{ __('Katalog Koleksi Buku') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl relative flex items-center gap-3 shadow-sm" role="alert">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl relative flex items-center gap-3 shadow-sm" role="alert">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:rounded-3xl border border-slate-200/60 p-6 sm:p-8">
                
                <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-6">
                    <div>
                        <h3 class="text-2xl font-extrabold text-slate-800 tracking-tight">Eksplorasi Buku Berdasarkan Kategori</h3>
                        <p class="text-slate-500 mt-1 font-medium">Temukan bahan bacaan favorit Anda dari ribuan koleksi perpustakaan.</p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3 w-full md:w-auto">
                        <div class="relative group">
                            <label for="searchInput" class="sr-only">Cari judul, penulis, ISBN</label>
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400 group-focus-within:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" id="searchInput" value="{{ $search }}" placeholder="Cari judul, penulis..." 
                                   class="pl-11 pr-4 py-3 w-full sm:w-72 bg-slate-50 border-transparent focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/10 rounded-xl shadow-sm transition-all duration-300 font-medium text-slate-700 placeholder:text-slate-400" 
                                   aria-label="Kolom pencarian buku">
                        </div>
                        
                        @hasanyrole('admin|pustakawan')
                        <a href="{{ route('books.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-primary to-green-600 text-white font-bold rounded-xl hover:shadow-lg hover:shadow-primary/30 hover:-translate-y-0.5 transition-all duration-300 text-center min-w-max focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Koleksi
                        </a>
                        @endhasanyrole
                    </div>
                </div>

                <!-- Books Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 xl:gap-8" id="booksGrid">
                    @forelse($books as $book)
                        <div class="group flex flex-col bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-primary/10 hover:-translate-y-1.5 transition-all duration-500 relative">
                            
                            <!-- Cover Area -->
                            <div class="relative h-64 sm:h-72 bg-slate-100 flex justify-center items-center overflow-hidden cursor-pointer w-full"
                                 onclick="window.dispatchEvent(new CustomEvent('open-book-modal', { detail: {
                                     title: '{{ addslashes($book->title) }}',
                                     author: '{{ addslashes($book->author) }}',
                                     published_year: '{{ $book->published_year }}',
                                     isbn: '{{ $book->isbn }}',
                                     stock: {{ $book->stock }},
                                     category: '{{ addslashes(optional($book->category)->name ?? "Tanpa Kategori") }}',
                                     description: '{{ addslashes(str_replace("\n", " ", $book->description ?? "")) }}',
                                     cover: '{{ $book->cover_image ? Storage::url($book->cover_image) : "" }}'
                                 } }))">
                                @if($book->cover_image)
                                    <img src="{{ Storage::url($book->cover_image) }}" alt="Sampul buku {{ $book->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-slate-900/0 to-transparent opacity-60"></div>
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-slate-100 to-slate-200"></div>
                                    <svg class="w-16 h-16 text-slate-300 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                @endif
                                
                                <!-- Hover Overlay (Glassmorphism) -->
                                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                    <span class="px-5 py-2.5 bg-white/20 backdrop-blur-md rounded-full text-white font-bold tracking-wide flex items-center gap-2 border border-white/30 shadow-xl transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Lihat Sinopsis
                                    </span>
                                </div>

                                <!-- Dynamic Badge -->
                                <div class="absolute top-4 left-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-white/90 backdrop-blur-sm text-slate-800 shadow-sm">
                                        {{ optional($book->category)->name ?? 'Umum' }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Detail Area -->
                            <div class="px-5 py-5 flex flex-col flex-grow bg-white">
                                <h4 class="text-lg font-extrabold text-slate-800 leading-snug mb-2 line-clamp-2 group-hover:text-primary transition-colors" title="{{ $book->title }}">{{ $book->title }}</h4>
                                <div class="text-sm font-semibold text-slate-500 mb-2 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <span class="sr-only">Penulis:</span> {{ $book->author }}
                                </div>
                                
                                <div class="mt-auto flex items-center justify-between pt-4">
                                    <div class="text-xs font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded">Terbit {{ $book->published_year }}</div>
                                    @if($book->stock > 0)
                                        <div class="text-xs font-bold text-green-600 flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Tersedia ({{ $book->stock }})
                                        </div>
                                    @else
                                        <div class="text-xs font-bold text-red-500 flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Habis
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Action Area -->
                            <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3">
                                @hasanyrole('admin|pustakawan')
                                    <a href="{{ route('books.edit', $book->id) }}" class="w-full sm:flex-1 text-center py-2.5 text-sm font-bold text-primary bg-primary/10 rounded-xl hover:bg-primary hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary" aria-label="Edit buku {{ $book->title }}">Edit</a>
                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini dari sistem?');" class="w-full sm:flex-1 text-center">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full py-2.5 text-sm font-bold text-red-600 bg-red-50 rounded-xl hover:bg-red-500 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" aria-label="Hapus buku {{ $book->title }}">Hapus</button>
                                    </form>
                                @endhasanyrole

                                @hasanyrole('siswa|guru')
                                    @if($book->stock > 0)
                                        <form action="{{ route('books.request', $book->id) }}" method="POST" class="w-full">
                                            @csrf
                                            <button type="submit" class="w-full py-2.5 font-bold text-sm bg-slate-900 text-white rounded-xl shadow-[0_4px_14px_0_rgba(15,23,42,0.39)] hover:shadow-[0_6px_20px_rgba(15,23,42,0.23)] hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 transition-all duration-300 flex justify-center items-center gap-2" aria-label="Pinjam buku {{ $book->title }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                Ajukan Pinjaman
                                            </button>
                                        </form>
                                    @else
                                        <button disabled class="w-full py-2.5 font-bold text-sm bg-slate-100 text-slate-400 rounded-xl cursor-not-allowed border border-slate-200" aria-label="Stok buku {{ $book->title }} habis">Habis Terpinjam</button>
                                    @endif
                                @endhasanyrole
                            </div>
                        </div>
                        
                        <!-- Book Modal (Alpine) -->
                        <div x-data="{ open: false, book: null }" 
                             @open-book-modal.window="open = true; book = $event.detail"
                             @keydown.escape.window="open = false"
                             class="relative z-50">
                            
                            <template x-if="open">
                                <div>
                                    <!-- Backdrop -->
                                    <div x-show="open" 
                                         x-transition:enter="ease-out duration-300"
                                         x-transition:enter-start="opacity-0 backdrop-blur-none"
                                         x-transition:enter-end="opacity-100 backdrop-blur-sm"
                                         x-transition:leave="ease-in duration-200"
                                         x-transition:leave-start="opacity-100 backdrop-blur-sm"
                                         x-transition:leave-end="opacity-0 backdrop-blur-none"
                                         class="fixed inset-0 bg-slate-900/60 transition-all" 
                                         @click="open = false"></div>

                                    <!-- Modal Panel -->
                                    <div class="fixed inset-0 z-10 overflow-y-auto">
                                        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                                            <div x-show="open" 
                                                 x-transition:enter="ease-out duration-300"
                                                 x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-90"
                                                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                                 x-transition:leave="ease-in duration-200"
                                                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                                 x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-90"
                                                 class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full max-w-3xl border border-white/20"
                                                 @click.away="open = false">
                                                
                                                <div class="bg-white px-6 pb-6 pt-8 sm:p-10 relative">
                                                    <!-- Close Button (Top Right) -->
                                                    <button @click="open = false" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors focus:outline-none">
                                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    </button>

                                                    <div class="sm:flex sm:items-start gap-8">
                                                        <!-- Left: Cover -->
                                                        <div class="mx-auto flex h-64 w-44 flex-shrink-0 items-center justify-center rounded-2xl bg-slate-100 sm:mx-0 sm:h-80 sm:w-56 overflow-hidden shadow-lg shadow-slate-200 border border-slate-200">
                                                            <template x-if="book.cover">
                                                                <img :src="book.cover" :alt="'Sampul ' + book.title" class="h-full w-full object-cover">
                                                            </template>
                                                            <template x-if="!book.cover">
                                                                <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                            </template>
                                                        </div>

                                                        <!-- Right: Info -->
                                                        <div class="mt-6 sm:mt-0 flex-1 flex flex-col justify-between">
                                                            <div>
                                                                <div class="flex items-center gap-2 mb-3">
                                                                    <span class="inline-flex items-center rounded-full bg-primary/10 px-3 py-1 text-xs font-bold text-primary ring-1 ring-inset ring-primary/20" x-text="book.category"></span>
                                                                    <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700 ring-1 ring-inset ring-green-600/20" x-text="'Stok: ' + book.stock"></span>
                                                                </div>
                                                                
                                                                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight leading-tight mb-2" x-text="book.title"></h3>
                                                                <p class="text-lg font-bold text-slate-500 mb-6" x-text="book.author"></p>

                                                                <div class="space-y-4">
                                                                    <div>
                                                                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Sinopsis Buku</h4>
                                                                        <p class="text-sm text-slate-600 leading-relaxed" x-text="book.description || 'Belum ada deskripsi untuk buku ini.'"></p>
                                                                    </div>
                                                                    
                                                                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                                                                        <div class="bg-slate-50 p-3 rounded-xl">
                                                                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Tahun Terbit</span>
                                                                            <span class="block text-sm font-semibold text-slate-800" x-text="book.published_year"></span>
                                                                        </div>
                                                                        <div class="bg-slate-50 p-3 rounded-xl">
                                                                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">ISBN</span>
                                                                            <span class="block text-sm font-mono font-semibold text-slate-800" x-text="book.isbn || '-'"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    @empty
                        <div class="col-span-full py-20 text-center flex flex-col items-center justify-center bg-slate-50/50 rounded-3xl border-2 border-dashed border-slate-200" id="emptyState">
                            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-sm mb-4">
                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-700 mb-1">Buku Tidak Ditemukan</h3>
                            <p class="text-slate-500 font-medium">Belum ada data buku yang sesuai dengan pencarian Anda.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-10" id="paginationLinks">
                    {{ $books->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- AJAX Live Search for Premium Grid -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const gridContainer = document.getElementById('booksGrid');
            let timeout = null;

            searchInput.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    const query = this.value;
                    
                    fetch(`{{ route('books.index') }}?search=${encodeURIComponent(query)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        gridContainer.innerHTML = '';
                        document.getElementById('paginationLinks').style.display = query ? 'none' : 'block';

                        if(data.length === 0) {
                            gridContainer.innerHTML = `
                                <div class="col-span-full py-20 text-center flex flex-col items-center justify-center bg-slate-50/50 rounded-3xl border-2 border-dashed border-slate-200">
                                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-sm mb-4">
                                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-700 mb-1">Hasil Pencarian Kosong</h3>
                                    <p class="text-slate-500 font-medium">Buku dengan kata kunci "${query}" tidak ditemukan di perpustakaan.</p>
                                </div>
                            `;
                            return;
                        }

                        data.forEach(book => {
                            const bdTitle = book.title ? book.title.replace(/'/g, "\\'") : '';
                            const bdAuthor = book.author ? book.author.replace(/'/g, "\\'") : '';
                            const categoryName = book.category ? book.category.name : 'Umum';
                            const bdCat = categoryName.replace(/'/g, "\\'");
                            const bdDesc = book.description ? book.description.replace(/\n/g, ' ').replace(/'/g, "\\'") : '';
                            const bdIsbn = book.isbn || '';
                            const bdCover = book.cover_image ? `/storage/${book.cover_image}` : '';

                            const coverHtml = book.cover_image 
                                ? `<img src="${bdCover}" alt="Sampul buku ${bdTitle}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                                   <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-slate-900/0 to-transparent opacity-60"></div>`
                                : `<div class="absolute inset-0 bg-gradient-to-br from-slate-100 to-slate-200"></div>
                                   <svg class="w-16 h-16 text-slate-300 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>`;
                                
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                            let actionHtml = '';
                            @hasanyrole('admin|pustakawan')
                            const editUrl = `{{ url('books') }}/${book.id}/edit`;
                            const deleteUrl = `{{ url('books') }}/${book.id}`;
                            actionHtml = `
                                <a href="${editUrl}" class="w-full sm:flex-1 text-center py-2.5 text-sm font-bold text-primary bg-primary/10 rounded-xl hover:bg-primary hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary" aria-label="Edit buku ${bdTitle}">Edit</a>
                                <form action="${deleteUrl}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini dari sistem?');" class="w-full sm:flex-1 text-center">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="w-full py-2.5 text-sm font-bold text-red-600 bg-red-50 rounded-xl hover:bg-red-500 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" aria-label="Hapus buku ${bdTitle}">Hapus</button>
                                </form>
                            `;
                            @endhasanyrole

                            @hasanyrole('siswa|guru')
                            const requestUrl = `{{ url('books') }}/${book.id}/request`;
                            if (book.stock > 0) {
                                actionHtml = `
                                    <form action="${requestUrl}" method="POST" class="w-full">
                                        <input type="hidden" name="_token" value="${csrfToken}">
                                        <button type="submit" class="w-full py-2.5 font-bold text-sm bg-slate-900 text-white rounded-xl shadow-[0_4px_14px_0_rgba(15,23,42,0.39)] hover:shadow-[0_6px_20px_rgba(15,23,42,0.23)] hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 transition-all duration-300 flex justify-center items-center gap-2" aria-label="Pinjam buku ${bdTitle}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            Ajukan Pinjaman
                                        </button>
                                    </form>
                                `;
                            } else {
                                actionHtml = `<button disabled class="w-full py-2.5 font-bold text-sm bg-slate-100 text-slate-400 rounded-xl cursor-not-allowed border border-slate-200" aria-label="Stok buku ${bdTitle} habis">Habis Terpinjam</button>`;
                            }
                            @endhasanyrole

                            const card = `
                                <div class="group flex flex-col bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-primary/10 hover:-translate-y-1.5 transition-all duration-500 relative">
                                    <div class="relative h-64 sm:h-72 bg-slate-100 flex justify-center items-center overflow-hidden cursor-pointer w-full"
                                         onclick="window.dispatchEvent(new CustomEvent('open-book-modal', { detail: {
                                             title: '${bdTitle}', author: '${bdAuthor}', published_year: '${book.published_year}', isbn: '${bdIsbn}',
                                             stock: ${book.stock}, category: '${bdCat}', description: '${bdDesc}', cover: '${bdCover}'
                                         } }))">
                                        ${coverHtml}
                                        
                                        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                            <span class="px-5 py-2.5 bg-white/20 backdrop-blur-md rounded-full text-white font-bold tracking-wide flex items-center gap-2 border border-white/30 shadow-xl transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                Lihat Sinopsis
                                            </span>
                                        </div>

                                        <div class="absolute top-4 left-4">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-white/90 backdrop-blur-sm text-slate-800 shadow-sm">
                                                ${categoryName}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="px-5 py-5 flex flex-col flex-grow bg-white">
                                        <h4 class="text-lg font-extrabold text-slate-800 leading-snug mb-2 line-clamp-2 group-hover:text-primary transition-colors" title="${bdTitle}">${book.title}</h4>
                                        <div class="text-sm font-semibold text-slate-500 mb-2 flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            <span class="sr-only">Penulis:</span> ${book.author}
                                        </div>
                                        
                                        <div class="mt-auto flex items-center justify-between pt-4">
                                            <div class="text-xs font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded">Terbit ${book.published_year}</div>
                                            ${book.stock > 0 
                                                ? `<div class="text-xs font-bold text-green-600 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Tersedia (${book.stock})</div>`
                                                : `<div class="text-xs font-bold text-red-500 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Habis</div>`
                                            }
                                        </div>
                                    </div>
                                    
                                    <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3">
                                        ${actionHtml}
                                    </div>
                                </div>
                            `;
                            gridContainer.insertAdjacentHTML('beforeend', card);
                        });
                    });
                }, 300);
            });
        });
    </script>
</x-app-layout>
