<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
            <nav aria-label="Navigasi kembali" class="mb-6">
                <a href="{{ route('buku') }}"
                    class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 shadow-sm shadow-slate-900/5 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali ke Daftar Buku
                </a>
            </nav>

            <header class="mb-10 max-w-2xl">
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Tambah Buku</h1>
                <p class="mt-3 text-base leading-7 text-slate-600">Tambahkan informasi, Genre, dan gambar cover buku baru ke
                    dalam koleksi Perpusda Sleman.</p>
                <div aria-hidden="true" class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-sky-600 to-sky-300">
                </div>
            </header>

            <section
                class="relative max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-900/5 sm:p-8"
                aria-labelledby="create-buku-form-heading">
                <div aria-hidden="true"
                    class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/70 to-transparent">
                </div>

                <div class="flex items-start gap-4">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-sky-50 text-sky-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h2 id="create-buku-form-heading"
                            class="text-lg font-semibold leading-6 tracking-tight text-slate-900">Informasi Buku</h2>
                        <p class="mt-1 text-sm text-slate-500">Lengkapi kolom di bawah ini sebelum menyimpan data buku.
                        </p>
                    </div>
                </div>

                <div aria-hidden="true" class="my-6 h-px bg-gradient-to-r from-sky-200 via-slate-200 to-transparent">
                </div>

                @if (session('pesan-gagal'))
                    <div role="alert"
                        class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('pesan-gagal') }}
                    </div>
                @endif

                <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6"
                    aria-labelledby="create-buku-form-heading">
                    @csrf

                    <div class="space-y-2">
                        <label for="judul" class="block text-sm font-medium text-slate-700">
                            Judul Buku <span aria-hidden="true" class="text-red-600">*</span>
                        </label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                            placeholder="Contoh: Laskar Pelangi" required enterkeyhint="next"
                            aria-describedby="judul-help @error('judul') judul-error @enderror"
                            @error('judul') aria-invalid="true" @enderror
                            class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('judul') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                        <p id="judul-help" class="text-xs text-slate-500">Masukkan judul buku yang jelas dan mudah
                            dikenali.</p>
                        @error('judul')
                            <p id="judul-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="harga" class="block text-sm font-medium text-slate-700">
                            Harga Buku <span aria-hidden="true" class="text-red-600">*</span>
                        </label>
                        <input type="number" id="harga" name="harga" value="{{ old('harga') }}"
                            min="0" step="1" placeholder="Contoh: 85000" required enterkeyhint="next"
                            aria-describedby="harga-help @error('harga') harga-error @enderror"
                            @error('harga') aria-invalid="true" @enderror
                            class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('harga') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                        <p id="harga-help" class="text-xs text-slate-500">Masukkan harga buku dalam Rupiah tanpa titik
                            atau koma.</p>
                        @error('harga')
                            <p id="harga-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="deskripsi" class="block text-sm font-medium text-slate-700">
                            Deskripsi Buku <span aria-hidden="true" class="text-red-600">*</span>
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                            placeholder="Tuliskan sinopsis atau ringkasan singkat isi buku..." required enterkeyhint="done"
                            aria-describedby="deskripsi-help @error('deskripsi') deskripsi-error @enderror"
                            @error('deskripsi') aria-invalid="true" @enderror
                            class="min-h-28 w-full rounded-lg border bg-white px-3.5 py-3 text-base leading-6 text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('deskripsi') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">{{ old('deskripsi') }}</textarea>
                        <p id="deskripsi-help" class="text-xs text-slate-500">Berikan gambaran singkat mengenai isi
                            atau tema utama buku.</p>
                        @error('deskripsi')
                            <p id="deskripsi-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="genre_id" class="block text-sm font-medium text-slate-700">
                            Genre Buku <span aria-hidden="true" class="text-red-600">*</span>
                        </label>
                        <select id="genre_id" name="genre_id" required
                            aria-describedby="genre_id-help @error('genre_id') genre_id-error @enderror"
                            @error('genre_id') aria-invalid="true" @enderror
                            class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('genre_id') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            <option value="" disabled @selected(old('genre_id') === null || old('genre_id') === '')>Pilih Genre</option>
                            @foreach ($genreList as $genre)
                                <option value="{{ $genre->id }}" @selected((string) old('genre_id') === (string) $genre->id)>
                                    {{ $genre->name }}
                                </option>
                            @endforeach
                        </select>
                        <p id="genre_id-help" class="text-xs text-slate-500">Pilih Genre yang sesuai untuk buku.</p>
                        @error('genre_id')
                            <p id="genre_id-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="gambar_cover" class="block text-sm font-medium text-slate-700">
                            Gambar Cover Buku <span aria-hidden="true" class="text-red-600">*</span>
                        </label>
                        <input type="file" id="gambar_cover" name="gambar_cover"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required
                            aria-describedby="gambar_cover-help @error('gambar_cover') gambar_cover-error @enderror"
                            @error('gambar_cover') aria-invalid="true" @enderror
                            class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-sm text-slate-900 outline-none transition file:mr-4 file:rounded-md file:border-0 file:bg-sky-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-sky-700 focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('gambar_cover') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                        <p id="gambar_cover-help" class="text-xs text-slate-500">Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
                        @error('gambar_cover')
                            <p id="gambar_cover-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div
                        class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('buku') }}"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-3 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg bg-sky-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 active:bg-sky-800">
                            Simpan Buku
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</x-layout>
