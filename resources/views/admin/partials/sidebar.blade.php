<aside class="flex flex-col border-b-4 border-ink bg-ink p-5 text-paper lg:min-h-screen lg:border-b-0 lg:border-r-4 lg:p-7">
    <a href="{{ route('home') }}" class="font-display text-2xl tracking-tight">Paw<span class="text-signal">Topia</span></a>
    <p class="mt-8 font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-paper/50">Dashboard</p>
    <nav class="mt-3 flex gap-2 overflow-x-auto lg:flex-col">
        <a href="{{ route('admin.dashboard') }}"
            class="shrink-0 border-2 px-4 py-3 font-mono text-sm font-bold {{ request()->routeIs('admin.dashboard') ? 'border-signal bg-signal text-ink' : 'border-transparent text-paper/80 hover:border-paper/30 hover:text-paper' }}">
            Ringkasan
        </a>
        @foreach ([
            'articles' => 'Artikel',
            'article-categories' => 'Kategori artikel',
            'reviews' => 'Ulasan',
            'services' => 'Layanan',
            'infos' => 'Informasi situs',
            'staff' => 'Tim',
            'social-media' => 'Sosial media',
        ] as $type => $label)
            <a href="{{ route('admin.content.index', ['type' => $type]) }}"
                class="shrink-0 border-2 px-4 py-3 font-mono text-sm {{ request()->route('type') === $type ? 'border-signal bg-signal font-bold text-ink' : 'border-transparent text-paper/80 hover:border-paper/30 hover:text-paper' }}">
                {{ $label }}
            </a>
        @endforeach
        <a href="{{ route('home') }}"
            class="shrink-0 border-2 border-transparent px-4 py-3 font-mono text-sm text-paper/80 hover:border-paper/30 hover:text-paper">
            Lihat situs ↗
        </a>
    </nav>

    <div class="mt-5 hidden border-t-2 border-paper/20 pt-5 lg:mt-auto lg:block">
        <p class="font-mono text-xs font-bold">{{ auth()->user()->name }}</p>
        <p class="mt-1 break-all text-xs text-paper/60">{{ auth()->user()->email }}</p>
        <form method="POST" action="{{ route('logout') }}" class="mt-5">
            @csrf
            <button class="font-mono text-xs font-bold uppercase underline decoration-signal underline-offset-4">Keluar →</button>
        </form>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 lg:hidden">
        @csrf
        <button class="border-2 border-paper/50 px-4 py-2 font-mono text-xs font-bold uppercase">Keluar</button>
    </form>
</aside>
