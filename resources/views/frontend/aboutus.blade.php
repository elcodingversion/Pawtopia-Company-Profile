<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <title>{{ $title }}</title>
    <link rel="icon" type="image/png" href="/img/favicon.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Mono:wght@400;700&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Archivo Black"', 'sans-serif'],
                        mono: ['"Space Mono"', 'monospace'],
                    },
                    maxWidth: { '6xl': '120rem' },
                    // Warna membaca CSS variable (format channel RGB supaya /80, /60 tetap jalan)
                    colors: {
                        paper: 'rgb(var(--color-paper) / <alpha-value>)',
                        ink: 'rgb(var(--color-ink) / <alpha-value>)',
                        signal: 'rgb(var(--color-signal) / <alpha-value>)',
                    },
                    boxShadow: {
                        brutal: '8px 8px 0 0 rgb(var(--color-signal))',
                        'brutal-sm': '4px 4px 0 0 rgb(var(--color-signal))',
                    },
                },
            },
            plugins: [
                function ({ addBase, addComponents }) {
                    // ---------- Variable warna + base ----------
                    addBase({
                        ':root': {
                            '--color-paper': '244 241 230', // #F4F1E6
                            '--color-ink': '33 49 99',      // #213163
                            '--color-signal': '211 100 70', // #D36446
                        },
                        html: { scrollBehavior: 'smooth' },
                        body: { fontFamily: '"Space Mono", monospace' },
                        'a:focus-visible, button:focus-visible, input:focus-visible': {
                            outline: '4px solid rgb(var(--color-signal))',
                            outlineOffset: '2px',
                        },
                        mark: {
                            backgroundColor: 'rgb(var(--color-signal))',
                            color: 'rgb(var(--color-ink))',
                            padding: '0 2px',
                        },
                        '@keyframes rise': {
                            from: { opacity: '0', transform: 'translateY(24px)' },
                            to: { opacity: '1', transform: 'none' },
                        },
                        '@media (prefers-reduced-motion: reduce)': {
                            html: { scrollBehavior: 'auto' },
                        },
                    });

                    // ---------- Komponen yang dipakai berulang ----------
                    addComponents({
                        /* Animasi masuk */
                        '.rise': { animation: 'rise 0.7s cubic-bezier(0.2, 0.7, 0.2, 1) both' },
                        '.rise-2': { animationDelay: '0.15s' },
                        '.rise-3': { animationDelay: '0.3s' },
                        '.rise-4': { animationDelay: '0.45s' },

                        /* Kartu: geser + bayangan oranye saat hover */
                        '.card-hover': {
                            position: 'relative',
                            transitionProperty: 'color, background-color, border-color, box-shadow, transform',
                            transitionDuration: '200ms',
                            transitionTimingFunction: 'cubic-bezier(0.4, 0, 0.2, 1)',
                        },
                        '.card-hover:hover': {
                            zIndex: '10',
                            transform: 'translate(-0.25rem, -0.25rem)',
                            backgroundColor: 'rgb(var(--color-ink))',
                            color: 'rgb(var(--color-paper))',
                            boxShadow: '8px 8px 0 0 rgb(var(--color-signal))',
                        },

                        /* Menu desktop */
                        '.desk-link.is-active': {
                            textDecoration: 'underline',
                            textDecorationColor: 'rgb(var(--color-signal))',
                            textDecorationThickness: '4px',
                            textUnderlineOffset: '6px',
                        },

                        /* Bottom bar mobile */
                        '.nav-item': { WebkitTapHighlightColor: 'transparent' },
                        '.nav-item.is-active': {
                            backgroundColor: 'rgb(var(--color-ink))',
                            color: 'rgb(var(--color-paper))',
                        },
                        '.nav-item.is-active .nav-icon': { color: 'rgb(var(--color-signal))' },
                        '.nav-item.is-active + .nav-item': { borderLeftColor: 'transparent' },

                        /* Tab layanan (service.html) */
                        '.tab-link.is-active': {
                            backgroundColor: 'rgb(var(--color-ink))',
                            color: 'rgb(var(--color-paper))',
                        },

                        /* Chip kategori (article.html) */
                        '.chip[aria-pressed="true"]': {
                            backgroundColor: 'rgb(var(--color-ink))',
                            color: 'rgb(var(--color-paper))',
                            boxShadow: '4px 4px 0 0 rgb(var(--color-signal))',
                        },

                        /* FAQ (service.html) */
                        '.faq-panel': {
                            display: 'grid',
                            gridTemplateRows: '0fr',
                            transition: 'grid-template-rows 0.4s cubic-bezier(0.2, 0.7, 0.2, 1)',
                        },
                        '.faq-panel > div': { overflow: 'hidden' },
                        '.faq-panel p': {
                            opacity: '0',
                            transform: 'translateY(-8px)',
                            transition: 'opacity 0.3s ease, transform 0.4s cubic-bezier(0.2, 0.7, 0.2, 1)',
                        },
                        '.faq-item.is-open .faq-panel': { gridTemplateRows: '1fr' },
                        '.faq-item.is-open .faq-panel p': {
                            opacity: '1',
                            transform: 'none',
                            transitionDelay: '0.08s',
                        },
                        '.faq-btn': { transition: 'background-color 0.2s, color 0.2s' },
                        '.faq-item.is-open .faq-btn': {
                            backgroundColor: 'rgb(var(--color-ink))',
                            color: 'rgb(var(--color-paper))',
                        },
                        '.faq-icon': { transition: 'transform 0.35s cubic-bezier(0.2, 0.7, 0.2, 1)' },
                        '.faq-item.is-open .faq-icon': {
                            transform: 'rotate(135deg)',
                            color: 'rgb(var(--color-signal))',
                        },

                        '@media (prefers-reduced-motion: reduce)': {
                            '.rise': { animation: 'none' },
                            '.faq-panel, .faq-panel p, .faq-icon, .faq-btn': { transition: 'none' },
                        },
                    });
                },
            ],
        };
    </script>
</head>

<body class="bg-paper text-ink antialiased pb-24 md:pb-0">

    <!-- NAV -->
    <header class="absolute inset-x-0 top-0 z-50 transition-transform duration-300">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a href="{{ route('home') }}" class="font-display text-2xl tracking-tight">PawTopia</a>
            <div class="hidden gap-8 font-mono text-sm md:flex">
                <a href="{{ route('home') }}" class="desk-link hover:underline underline-offset-4">Beranda</a>
                <a href="{{ route('service') }}" class="desk-link hover:underline underline-offset-4">Layanan</a>
                <a href="{{ route('article') }}" class="desk-link hover:underline underline-offset-4">Artikel</a>
                <a href="{{ route('aboutus') }}" aria-current="page"
                    class="desk-link is-active hover:underline underline-offset-4">Tentang</a>
            </div>
            <div class="flex items-center gap-2 md:gap-3">
                <a href="{{ route('login') }}"
                    class="border-4 border-ink bg-paper px-3 py-2 font-mono text-sm font-bold text-ink hover:bg-ink hover:text-paper md:px-4">Login</a>
                <a href="{{ route('home') }}#kontak"
                    class="border-4 border-ink bg-ink px-3 py-2 font-mono text-sm font-bold text-paper hover:bg-signal hover:text-ink md:px-4">Hubungi
                    Kami</a>
            </div>
        </nav>
    </header>

    <!-- BOTTOM NAV (MOBILE) -->
    <nav aria-label="Navigasi utama"
        class="fixed inset-x-0 bottom-0 z-50 border-t-4 border-ink bg-paper md:hidden pb-[env(safe-area-inset-bottom)]">
        <div class="grid grid-cols-4 font-mono text-[11px] font-bold">
            <a href="{{ route('home') }}" data-spy="beranda"
                class="nav-item flex min-h-[56px] flex-col items-center justify-center gap-1 py-2 active:bg-ink active:text-paper">
                <svg class="nav-icon h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 10.5 12 3l9 7.5" />
                    <path d="M5 9.5V21h14V9.5" />
                    <path d="M10 21v-6h4v6" />
                </svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('service') }}" data-spy="layanan"
                class="nav-item flex min-h-[56px] flex-col items-center justify-center gap-1 border-l-4 border-ink py-2 active:bg-ink active:text-paper">
                <svg class="nav-icon h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                </svg>
                <span>Layanan</span>
            </a>
            <a href="{{ route('article') }}" data-spy="artikel"
                class="nav-item flex min-h-[56px] flex-col items-center justify-center gap-1 border-l-4 border-ink py-2 active:bg-ink active:text-paper">
                <svg class="nav-icon h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="16" />
                    <path d="M7 8h10M7 12h10M7 16h6" />
                </svg>
                <span>Artikel</span>
            </a>
            <a href="{{ route('aboutus') }}" data-spy="tentang"
                class="nav-item flex min-h-[56px] flex-col items-center justify-center gap-1 border-l-4 border-ink py-2 active:bg-ink active:text-paper">
                <svg class="nav-icon h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7" />
                </svg>
                <span>Tentang</span>
            </a>
        </div>
    </nav>

    <!-- HERO TENTANG -->
    <section class="relative border-b-4 border-ink">
        <div class="mx-auto max-w-6xl px-5 pb-16 pt-36 md:pb-24 md:pt-44">
            <p class="rise font-mono text-sm font-bold">/ TENTANG KAMI</p>
            <h1 class="rise rise-2 mt-4 max-w-full font-display text-[10vw] leading-[1.05] tracking-tighter sm:text-[9vw] md:text-[6.25rem] lg:text-[7rem]">
                <span class="inline-block whitespace-nowrap bg-signal px-2">PAWTOPIA</span>
                SAHABAT <br>BARU DI RUMAH
            </h1>
            <p class="rise rise-3 mt-6 max-w-2xl text-lg md:mt-8 md:text-xl">
                {{ $siteInfo->get('company_description', 'PawTopia adalah pet shop dan tempat adopsi yang membantu keluarga merawat serta menemukan sahabat hewan.') }}
            </p>
        </div>
    </section>

    <!-- PERUSAHAAN -->
    <section class="border-b-4 border-ink">
        <div class="mx-auto grid max-w-6xl gap-10 px-5 py-20 md:grid-cols-2">
            <h2 class="font-display text-4xl md:text-6xl tracking-tight">PERUSAHAAN</h2>
            <div class="space-y-5 text-lg">
                <p>{{ $siteInfo->get('company_story_1', 'PawTopia hadir dari kecintaan pada hewan dan keinginan agar setiap sahabat berbulu mendapat rumah yang penuh kasih.') }}</p>
                <p>{{ $siteInfo->get('company_story_2', 'Kami menyediakan kebutuhan hewan peliharaan dan mendampingi proses adopsi dengan mengutamakan kesehatan, kenyamanan, serta tanggung jawab pemilik.') }}</p>
            </div>
        </div>
    </section>

    <!-- PENDIRI -->
    @if ($founder)
        <section class="border-b-4 border-ink bg-ink text-paper">
            <div class="mx-auto max-w-6xl px-5 py-20">
                <h2 class="font-display text-4xl md:text-6xl tracking-tight">PENDIRI</h2>
                <div class="mt-12 grid gap-0 border-4 border-paper md:grid-cols-2">
                    <div class="flex items-center justify-center border-b-4 border-paper p-10 md:border-b-0 md:border-r-4">
                        @php
                            $founderPhoto = $founder->photo ?: $siteInfo->get('founder_photo');
                        @endphp
                        @if ($founderPhoto)
                            <img src="{{ asset('storage/' . $founderPhoto) }}" alt="{{ $founder->name }}"
                                class="h-48 w-48 rounded-full border-4 border-paper object-cover" />
                        @else
                            <div class="flex h-48 w-48 items-center justify-center border-4 border-paper bg-signal font-display text-6xl text-ink">
                                {{ $founder->initials ?: \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($founder->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>
                    <div class="p-8 md:p-10">
                        <p class="font-mono text-sm text-signal">{{ $founder->role }}</p>
                        <h3 class="mt-2 font-display text-3xl md:text-4xl">{{ $founder->name }}</h3>
                        <p class="mt-5 text-paper/80">{{ $founder->bio }}</p>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- STAF -->
    <section class="border-b-4 border-ink">
        <div class="mx-auto max-w-6xl px-5 py-20">
            <h2 class="font-display text-4xl md:text-6xl tracking-tight">TIM KAMI</h2>
            <div class="mt-12 grid gap-0 border-4 border-ink md:grid-cols-3">
                @forelse ($staff as $member)
                    <article class="card-hover border-b-4 border-ink p-8 md:border-r-4 md:border-b-0">
                        @if ($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}"
                                class="mb-6 h-32 w-32 rounded-full border-4 border-ink object-cover" />
                        @else
                            <div class="mb-6 flex h-32 w-32 items-center justify-center border-4 border-ink bg-signal font-display text-3xl">
                                {{ $member->initials ?: \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member->name, 0, 2)) }}
                            </div>
                        @endif
                        <p class="font-mono text-xs">{{ $member->role }}</p>
                        <h3 class="mt-3 font-display text-2xl">{{ $member->name }}</h3>
                        <p class="mt-4">{{ $member->bio }}</p>
                    </article>
                @empty
                    <p class="p-8 md:col-span-3">Informasi tim akan segera tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- VISI MISI -->
    <section class="border-b-4 border-ink">
        <div class="mx-auto grid max-w-6xl gap-0 px-5 py-20 md:grid-cols-2">
            <div class="border-4 border-ink p-8 md:p-10 md:border-r-0">
                <p class="font-mono text-sm font-bold">01 / VISI</p>
                <h2 class="mt-4 font-display text-3xl md:text-4xl">{{ $siteInfo->get('company_vision', 'Menjadi rumah yang ramah bagi hewan dan keluarga yang menyayanginya.') }}</h2>
            </div>
            <div class="border-4 border-ink p-8 md:p-10 md:border-l-0">
                <p class="font-mono text-sm font-bold">02 / MISI</p>
                <ul class="mt-4 space-y-4 text-lg">
                    @foreach (['company_mission_1', 'company_mission_2', 'company_mission_3'] as $missionKey)
                        @if ($siteInfo->has($missionKey))
                            <li>— {{ $siteInfo->get($missionKey) }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <!-- KELEBIHAN -->
    <section class="border-b-4 border-ink bg-ink text-paper">
        <div class="mx-auto max-w-6xl px-5 py-20">
            <h2 class="font-display text-4xl md:text-6xl tracking-tight">KENAPA PAWTOPIA</h2>
            <ol class="mt-12 grid gap-8 md:grid-cols-3">
                <li class="border-t-4 border-signal pt-6">
                    <p class="font-mono text-sm">01</p>
                    <h3 class="mt-2 font-display text-2xl">Tanpa Ribet</h3>
                    <p class="mt-3 text-paper/80">Kami membantu memilih perlengkapan dan kebutuhan yang sesuai dengan hewan kesayangan.</p>
                </li>
                <li class="border-t-4 border-signal pt-6">
                    <p class="font-mono text-sm">02</p>
                    <h3 class="mt-2 font-display text-2xl">Satu Pintu</h3>
                    <p class="mt-3 text-paper/80">Produk pilihan dan informasi perawatan tersedia dalam satu tempat.</p>
                </li>
                <li class="border-t-4 border-signal pt-6">
                    <p class="font-mono text-sm">03</p>
                    <h3 class="mt-2 font-display text-2xl">Bisa Dikelola Sendiri</h3>
                    <p class="mt-3 text-paper/80">Kami mendampingi calon adopter agar setiap hewan menemukan rumah yang tepat.</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-signal">
        <div class="mx-auto max-w-6xl px-5 py-20 text-center">
            <h2 class="font-display text-4xl md:text-7xl tracking-tight">SIAP BERTEMU?</h2>
            <p class="mx-auto mt-6 max-w-xl text-lg">Tanyakan kebutuhan hewan Anda atau mulai percakapan tentang adopsi.
            </p>
            <div class="mt-10 flex flex-col items-center gap-4 sm:flex-row sm:justify-center">
                <a href="mailto:{{ $siteInfo->get('contact_email', 'halo@pawtopia.id') }}"
                    class="border-4 border-ink bg-ink px-8 py-4 font-mono font-bold text-paper hover:bg-paper hover:text-ink">{{ $siteInfo->get('contact_email', 'halo@pawtopia.id') }}</a>
                <a href="{{ $siteInfo->get('contact_whatsapp_url', 'https://wa.me/6281234567890') }}"
                    class="border-4 border-ink bg-paper px-8 py-4 font-mono font-bold hover:bg-ink hover:text-paper">WhatsApp:
                    {{ $siteInfo->get('contact_phone', '0812-3456-7890') }}</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    @include('frontend.layouts.component.footer')

    <script>
        const header = document.querySelector('header');
        const onScroll = () => {
            const scrolled = window.scrollY > 80;
            if (scrolled === header.classList.contains('fixed')) return;
            header.style.transition = 'none';
            if (scrolled) {
                header.classList.remove('absolute');
                header.classList.add('fixed', 'bg-paper', 'border-b-4', 'border-ink', '-translate-y-full');
                header.offsetHeight;
                header.style.transition = '';
                requestAnimationFrame(() => requestAnimationFrame(() => header.classList.remove('-translate-y-full')));
            } else {
                header.classList.remove('fixed', 'bg-paper', 'border-b-4', 'border-ink', '-translate-y-full');
                header.classList.add('absolute');
                header.offsetHeight;
                header.style.transition = '';
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    </script>

    <!-- Tandai item bottom-nav & desktop-nav yang aktif sesuai halaman -->
    <script>
        (function () {
            const path = location.pathname.replace(/\/+$/, '').split('/').pop().toLowerCase();
            const map = {
                '': 'beranda',
                'index.html': 'beranda',
                'service': 'layanan',
                'service.html': 'layanan',
                'article': 'artikel',
                'article.html': 'artikel',
                'aboutus': 'tentang',
                'aboutus.html': 'tentang',
            };
            const current = map[path] || 'beranda';

            // Bottom nav (mobile)
            document.querySelectorAll('.nav-item').forEach((el) => {
                const on = el.dataset.spy === current;
                el.classList.toggle('is-active', on);
                if (on) el.setAttribute('aria-current', 'page');
                else el.removeAttribute('aria-current');
            });

            // Desktop nav (sinkron)
            const labelMap = {
                beranda: 'Beranda',
                layanan: 'Layanan',
                artikel: 'Artikel',
                tentang: 'Tentang',
            };
            const activeLabel = labelMap[current];
            document.querySelectorAll('.desk-link').forEach((a) => {
                const on = a.textContent.trim() === activeLabel;
                a.classList.toggle('is-active', on);
                if (on) a.setAttribute('aria-current', 'page');
                else a.removeAttribute('aria-current');
            });
        })();
    </script>

</body>

</html>