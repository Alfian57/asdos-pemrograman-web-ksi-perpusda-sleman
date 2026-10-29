<x-layout>
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Ini adalah buku</h1>
            <p class="mt-2 text-gray-600">Jelajahi koleksi buku pilihan kami di Perpusda Sleman</p>
        </div>

        {{-- Buku Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($bukuList as $buku)
                <x-card :buku="$buku" />
            @endforeach
        </div>
    </main>
</x-layout>
