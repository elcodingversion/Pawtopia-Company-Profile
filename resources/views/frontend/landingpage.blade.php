@extends('frontend.layouts.component.main')

@section('content')
<main>
    <!-- BERANDA / HERO -->
    <section id="beranda" class="relative border-b-4 border-ink">
        <div class="mx-auto max-w-6xl px-5 pb-20 pt-36 md:pb-32 md:pt-44">
            <h1 class="rise max-w-full font-display text-[12vw] leading-[1.05] tracking-tighter sm:text-[11vw] md:text-[7.5rem] lg:text-[8.5rem]">
                ADOPSI.<br />
                RAWAT.<br />
                <span class="inline-block whitespace-nowrap bg-signal px-2">PAWTOPIA.</span>
            </h1>
            <p class="rise rise-2 mt-6 max-w-xl text-lg md:mt-8 md:text-xl">
                PawTopia adalah pet shop dan tempat adopsi yang membantu Anda menemukan sahabat berbulu, memilih
                perlengkapan, dan merawat hewan kesayangan dengan penuh perhatian.
            </p>
            <div class="rise rise-3 mt-10 flex flex-col gap-4 sm:flex-row">
                <a href="#kontak"
                    class="border-4 border-ink bg-ink px-6 py-4 text-center font-mono font-bold text-paper shadow-brutal hover:translate-x-1 hover:translate-y-1 hover:shadow-none">Mulai
                    Proyek</a>
                <a href="{{ route('service') }}"
                    class="border-4 border-ink bg-paper px-6 py-4 text-center font-mono font-bold hover:bg-ink hover:text-paper">Lihat
                    Layanan</a>
            </div>

        </div>
    </section>

    <!-- PROSES -->
    <section id="proses" class="border-b-4 border-ink bg-ink text-paper">
        <div class="mx-auto max-w-6xl px-5 py-20">
            <h2 class="font-display text-4xl md:text-6xl tracking-tight">PROSES</h2>
            <ol class="mt-12 grid gap-8 md:grid-cols-3">
                <li class="border-t-4 border-signal pt-6">
                    <p class="font-mono text-sm">01</p>
                    <h3 class="mt-2 font-display text-2xl">Diskusi</h3>
                    <p class="mt-3 text-paper/80">Kami membantu mengenal kebutuhan Anda dan calon sahabat baru.</p>
                </li>
                <li class="border-t-4 border-signal pt-6">
                    <p class="font-mono text-sm">02</p>
                    <h3 class="mt-2 font-display text-2xl">Bangun</h3>
                    <p class="mt-3 text-paper/80">Temukan produk perawatan dan hewan yang siap diadopsi secara bertanggung jawab.</p>
                </li>
                <li class="border-t-4 border-signal pt-6">
                    <p class="font-mono text-sm">03</p>
                    <h3 class="mt-2 font-display text-2xl">Serah Terima</h3>
                    <p class="mt-3 text-paper/80">Kami berbagi panduan agar sahabat baru merasa aman dan nyaman di rumah.</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- LAYANAN -->
    <section id="layanan" class="border-b-4 border-ink">
        <div class="mx-auto max-w-6xl px-5 py-20">
            <h2 class="font-display text-4xl md:text-6xl tracking-tight">LAYANAN</h2>

            <div class="mt-12 grid grid-cols-1 gap-[4px] border-4 border-ink bg-ink md:grid-cols-2 xl:grid-cols-4">
                @forelse ($services as $service)
                    <article class="relative bg-paper p-8 card-hover">
                        <h3 class="font-display text-2xl">{{ $service->name }}</h3>
                        <p class="mt-4">{{ $service->description }}</p>
                        @if ($service->features)
                            <ul class="mt-6 space-y-2 font-mono text-sm">
                                @foreach ($service->features as $feature)
                                    <li>— {{ $feature }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @empty
                    <p class="bg-paper p-8 md:col-span-2 xl:col-span-4">Informasi layanan akan segera tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ARTIKEL -->
    <section id="artikel" class="border-b-4 border-ink">
        <div class="mx-auto max-w-6xl px-5 py-20">
            <h2 class="font-display text-4xl md:text-6xl tracking-tight">ARTIKEL</h2>

            <div class="mt-12 grid gap-0 border-4 border-ink md:grid-cols-2 xl:grid-cols-4">
                @forelse ($articles as $article)
                    <article class="relative flex flex-col border-b-4 border-ink p-8 card-hover md:[&:nth-child(2n)]:border-l-4 xl:[&:nth-child(2n)]:border-l-0 xl:[&:nth-child(n+3)]:border-t-4 xl:[&:nth-child(4n+2)]:border-l-4 xl:[&:nth-child(4n+4)]:border-l-4">
                        <p class="font-mono text-xs">{{ $article->published_at?->format('d M Y') ?? 'Segera terbit' }}</p>
                        <h3 class="mt-4 font-display text-xl">{{ $article->title }}</h3>
                        <p class="mt-3">{{ $article->excerpt }}</p>
                        <a href="{{ route('article.show', $article->slug) }}"
                            class="mt-auto self-start pt-6 font-mono text-sm font-bold underline underline-offset-4 after:absolute after:inset-0 after:content-['']">Baca
                            selengkapnya</a>
                    </article>
                @empty
                    <p class="p-8 md:col-span-2 xl:col-span-4">Artikel akan segera hadir.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ULASAN -->
    <section id="ulasan" class="border-b-4 border-ink">
        <div class="mx-auto max-w-6xl px-5 py-20">
            <div class="flex items-end justify-between gap-6">
                <h2 class="font-display text-4xl md:text-6xl tracking-tight">ULASAN</h2>
                <div class="flex gap-3">
                    <button type="button" id="ulasan-prev" aria-label="Ulasan sebelumnya"
                        class="h-12 w-12 border-4 border-ink font-mono text-xl font-bold hover:bg-ink hover:text-paper">&lt;</button>
                    <button type="button" id="ulasan-next" aria-label="Ulasan berikutnya"
                        class="h-12 w-12 border-4 border-ink font-mono text-xl font-bold hover:bg-ink hover:text-paper">&gt;</button>
                </div>
            </div>

            <div class="embla mt-12">
                <div
                    class="embla__viewport overflow-x-auto snap-x snap-mandatory p-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    <div class="embla__container flex">
                        @forelse ($reviews as $review)
                            <div class="embla__slide min-w-0 flex-[0_0_100%] border-ink md:flex-[0_0_50%] lg:flex-[0_0_33.333%] md:border-r-4">
                                <figure class="relative h-full p-8 card-hover">
                                    <blockquote class="text-lg">“{{ $review->quote }}”</blockquote>
                                    <figcaption class="mt-6 font-mono text-sm">— {{ $review->author }}, {{ $review->role }}</figcaption>
                                </figure>
                            </div>
                        @empty
                            <p class="p-8">Ulasan akan segera hadir.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- KONTAK -->
    <section id="kontak" class="bg-signal">
        <div class="mx-auto max-w-6xl px-5 py-20 text-center">
            <h2 class="font-display text-4xl md:text-7xl tracking-tight">SIAP BERTEMU?</h2>
            <p class="mx-auto mt-6 max-w-xl text-lg">Hubungi kami untuk bertanya tentang produk, perawatan, atau proses adopsi.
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
</main>
@endsection
