<div
    class="group flex flex-col rounded-xl bg-gray-800 border border-emerald-500/40 p-6 shadow-xl shadow-emerald-500/10 transition-all duration-300 hover:bg-gray-800/60 hover:border-white/10 hover:shadow-md hover:shadow-black/20 hover:-translate-y-1">

    {{-- Header --}}
    <div class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-3">
            <div
                class="flex items-center justify-center w-10 h-10 rounded-lg bg-emerald-500/25 text-emerald-400 shrink-0 group-hover:bg-emerald-500/15 transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-emerald-300 group-hover:text-white transition-colors duration-200">
                {{ $buku->judul }}
            </h3>
        </div>
        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0">
            Rp {{ number_format($buku->harga, 0, ',', '.') }}
        </span>
    </div>

    {{-- Divider --}}
    <div class="mt-4 mb-3 h-px bg-gradient-to-r from-emerald-500/30 via-white/5 to-transparent"></div>

    {{-- Description --}}
    <p class="text-sm leading-relaxed text-gray-300 group-hover:text-gray-400 transition-colors duration-200">
        {{ $buku->deskripsi }}
    </p>
</div>
