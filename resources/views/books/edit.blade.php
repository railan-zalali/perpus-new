<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('books.index') }}" class="p-2 rounded-full hover:bg-white/50 transition bg-white shadow-sm text-gray-600 hover:text-gray-900" aria-label="Kembali ke Katalog">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Perbarui Koleksi Buku') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                <div class="p-6 sm:px-10 bg-gray-50/50 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Edit Detail Buku
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">Perbarui informasi mengenai buku <strong>{{ $book->title }}</strong> di bawah ini.</p>
                </div>

                <div class="p-6 sm:p-10">
                    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                            
                            <!-- Judul -->
                            <div class="col-span-1 md:col-span-2 relative group">
                                <label for="title" class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-[0] bg-white px-2 peer-focus:px-2 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 left-3">Judul Buku <span class="text-red-500">*</span></label>
                                <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" class="block px-4 pb-3 pt-4 w-full text-sm text-gray-900 bg-transparent rounded-lg border-1 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer transition-colors focus:shadow-sm" placeholder=" " required autofocus />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <!-- Penulis -->
                            <div class="relative group">
                                <label for="author" class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-[0] bg-white px-2 peer-focus:px-2 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 left-3">Penulis <span class="text-red-500">*</span></label>
                                <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" class="block px-4 pb-3 pt-4 w-full text-sm text-gray-900 bg-transparent rounded-lg border-1 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer transition-colors focus:shadow-sm" placeholder=" " required />
                                <x-input-error :messages="$errors->get('author')" class="mt-2" />
                            </div>

                            <!-- Kategori -->
                            <div class="relative group mt-1">
                                <label for="category_id" class="absolute text-xs font-semibold text-gray-500 -top-2 left-3 bg-white px-1 z-10">Kategori <span class="text-red-500">*</span></label>
                                <select id="category_id" name="category_id" class="block w-full text-sm text-gray-900 bg-transparent rounded-lg border-1 border-gray-300 focus:outline-none focus:ring-0 focus:border-primary py-3.5 px-4 transition-colors focus:shadow-sm" required>
                                    <option value="" disabled>Pilih Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ (old('category_id', $book->category_id) == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                            </div>

                            <!-- ISBN -->
                            <div class="relative group">
                                <label for="isbn" class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-[0] bg-white px-2 peer-focus:px-2 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 left-3">ISBN (Opsional)</label>
                                <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="block px-4 pb-3 pt-4 w-full text-sm text-gray-900 bg-transparent rounded-lg border-1 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer transition-colors focus:shadow-sm" placeholder=" " />
                                <x-input-error :messages="$errors->get('isbn')" class="mt-2" />
                            </div>

                            <!-- Tahun Terbit -->
                            <div class="relative group">
                                <label for="published_year" class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-[0] bg-white px-2 peer-focus:px-2 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 left-3">Tahun Terbit <span class="text-red-500">*</span></label>
                                <input type="number" id="published_year" name="published_year" value="{{ old('published_year', $book->published_year) }}" class="block px-4 pb-3 pt-4 w-full text-sm text-gray-900 bg-transparent rounded-lg border-1 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer transition-colors focus:shadow-sm" placeholder=" " required />
                                <x-input-error :messages="$errors->get('published_year')" class="mt-2" />
                            </div>

                            <!-- Stok -->
                            <div class="relative group">
                                <label for="stock" class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-[0] bg-white px-2 peer-focus:px-2 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 left-3">Stok Buku <span class="text-red-500">*</span></label>
                                <input type="number" id="stock" name="stock" value="{{ old('stock', $book->stock) }}" min="0" class="block px-4 pb-3 pt-4 w-full text-sm text-gray-900 bg-transparent rounded-lg border-1 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer transition-colors focus:shadow-sm" placeholder=" " required />
                                <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                            </div>

                            <!-- Sampul (Cover) -->
                            <div class="col-span-1 md:col-span-2">
                                <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-2">Ubah Sampul Buku (Opsional)</label>
                                <div class="mt-1 flex flex-col sm:flex-row gap-6">
                                    <div class="flex-1 px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-primary hover:bg-gray-50 transition">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600 justify-center">
                                                <label for="cover_image" class="relative cursor-pointer bg-transparent rounded-md font-medium text-primary hover:text-primary/80 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                                                    <span>Pilih file gambar</span>
                                                    <input id="cover_image" name="cover_image" type="file" class="sr-only" accept="image/*">
                                                </label>
                                                <p class="pl-1">atau drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG, WEBP up to 2MB</p>
                                        </div>
                                    </div>
                                    
                                    @if($book->cover_image)
                                    <div class="w-full sm:w-1/3 flex flex-col items-center justify-center p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <span class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Cover Saat Ini</span>
                                        <img src="{{ Storage::url($book->cover_image) }}" alt="Current Cover" class="h-32 object-cover rounded-lg shadow-sm border border-gray-200">
                                    </div>
                                    @endif
                                </div>
                                <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
                            </div>

                            <!-- Deskripsi Singkat -->
                            <div class="col-span-1 md:col-span-2 relative group mt-2">
                                <label for="description" class="absolute text-xs font-semibold text-gray-500 -top-2 left-3 bg-white px-1 z-10">Sinopsis / Deskripsi Singkat</label>
                                <textarea id="description" name="description" rows="4" class="block px-4 py-3 w-full text-sm text-gray-900 bg-transparent rounded-lg border-1 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer transition-colors focus:shadow-sm">{{ old('description', $book->description) }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-100 mt-8 gap-3">
                            <a href="{{ route('books.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors">
                                Batal
                            </a>
                            <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-primary rounded-lg shadow-sm hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
