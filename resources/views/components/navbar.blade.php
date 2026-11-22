<nav class="sticky top-0 z-50 border-b border-sky-100 bg-white/95 shadow-sm shadow-slate-900/5 backdrop-blur-xl">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[4.5rem] items-center justify-between gap-4">
            <a href="{{ route('beranda') }}" class="group inline-flex shrink-0 items-center gap-3 rounded-xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-sky-600">
                <img src="{{ asset('images/perpusda-sleman-logo.png') }}" alt="" aria-hidden="true" class="h-10 w-14 object-contain transition duration-200 group-hover:-rotate-3 group-hover:scale-105">
                <span class="text-lg font-bold tracking-tight text-sky-800 transition-colors group-hover:text-sky-900 sm:text-xl">Perpusda Sleman</span>
            </a>

            @php
                $links = [
                    ['href' => route('beranda'), 'routeName' => 'beranda', 'label' => 'Beranda'],
                    ['href' => route('buku'), 'routeName' => 'buku', 'label' => 'Buku'],
                    ['href' => route('tentang-kami'), 'routeName' => 'tentang-kami', 'label' => 'Tentang Kami'],
                ];
            @endphp

            <div class="hidden items-center gap-3 sm:flex">
                <ul class="flex items-center gap-1 rounded-2xl border border-sky-100 bg-sky-50/70 p-1">
                    @foreach ($links as $link)
                        @php
                            $isActive = request()->routeIs($link['routeName']);
                        @endphp
                        <li>
                            <a href="{{ $link['href'] }}"
                                class="rounded-xl px-3.5 py-2 text-sm font-medium transition duration-200 {{ $isActive ? 'bg-white text-sky-800 shadow-sm ring-1 ring-sky-100' : 'text-slate-600 hover:bg-white hover:text-sky-800' }}">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-sky-700 transition hover:bg-sky-50 hover:text-sky-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl bg-sky-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        Masuk
                    </a>
                @endauth
            </div>

            <button type="button"
                class="inline-flex items-center justify-center rounded-xl border border-sky-100 bg-white p-2.5 text-slate-600 shadow-sm transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 sm:hidden"
                aria-label="Buka menu"
                onclick="this.closest('nav').querySelector('#mobile-menu').classList.toggle('hidden')">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-sky-100 bg-white px-4 py-3 sm:hidden">
        <ul class="mx-auto flex max-w-7xl flex-col gap-1">
            @foreach ($links as $link)
                @php
                    $isActive = request()->routeIs($link['routeName']);
                @endphp
                <li>
                    <a href="{{ $link['href'] }}"
                        class="block rounded-xl px-4 py-3 text-sm font-medium transition duration-200 {{ $isActive ? 'bg-sky-50 text-sky-800' : 'text-slate-600 hover:bg-sky-50 hover:text-sky-800' }}">
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
            <li class="pt-1">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-sky-700 transition hover:bg-sky-50 hover:text-sky-900">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block rounded-xl px-4 py-3 text-sm font-semibold text-sky-700 transition hover:bg-sky-50 hover:text-sky-900">
                        Masuk
                    </a>
                @endauth
            </li>
        </ul>
    </div>
</nav>
