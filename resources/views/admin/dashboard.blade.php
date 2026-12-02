@extends('admin.layout')

@section('admin-content')
<header class="flex flex-wrap items-start justify-between gap-5 border-b-4 border-ink pb-6">
    <div>
        <p class="font-mono text-xs font-bold uppercase text-ink/60">PawTopia / Admin</p>
        <h1 class="mt-2 font-display text-3xl tracking-tight md:text-5xl">DASHBOARD</h1>
        <p class="mt-2 text-sm">Kelola konten website dan pantau aktivitas pengguna.</p>
    </div>
    <div class="border-4 border-ink bg-signal px-4 py-3 font-mono text-xs font-bold uppercase">
        Admin aktif <span class="ml-2 inline-block h-2.5 w-2.5 rounded-full bg-ink"></span>
    </div>
</header>

<section aria-label="Statistik" class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <article class="border-4 border-ink bg-paper p-5 shadow-brutal-sm">
        <p class="font-mono text-xs font-bold uppercase">Total pengguna</p>
        <p class="mt-5 font-display text-5xl">{{ number_format($totalUsers) }}</p>
        <p class="mt-2 text-xs">{{ number_format($totalAdmins) }} admin · {{ number_format($totalMembers) }} pengguna</p>
    </article>
    <article class="border-4 border-ink bg-signal p-5 shadow-brutal-sm">
        <p class="font-mono text-xs font-bold uppercase">Artikel</p>
        <p class="mt-5 font-display text-5xl">{{ number_format($totalArticles) }}</p>
        <p class="mt-2 text-xs">{{ number_format($totalArticleCategories) }} kategori artikel</p>
    </article>
    <article class="border-4 border-ink bg-ink p-5 text-paper shadow-brutal-sm">
        <p class="font-mono text-xs font-bold uppercase">Layanan &amp; ulasan</p>
        <p class="mt-5 font-display text-5xl">{{ number_format($totalServices) }} / {{ number_format($totalReviews) }}</p>
        <p class="mt-2 text-xs text-paper/70">Layanan / ulasan</p>
    </article>
    <article class="border-4 border-ink bg-white p-5 shadow-brutal-sm">
        <p class="font-mono text-xs font-bold uppercase">Informasi situs</p>
        <p class="mt-5 font-display text-5xl">{{ number_format($totalInfos) }}</p>
        <a href="{{ route('admin.content.index', ['type' => 'infos']) }}" class="mt-2 inline-block font-mono text-xs font-bold underline underline-offset-4">Kelola informasi →</a>
    </article>
    <article class="border-4 border-ink bg-white p-5 shadow-brutal-sm">
        <p class="font-mono text-xs font-bold uppercase">Tim</p>
        <p class="mt-5 font-display text-5xl">{{ number_format($totalStaff) }}</p>
        <a href="{{ route('admin.content.index', ['type' => 'staff']) }}" class="mt-2 inline-block font-mono text-xs font-bold underline underline-offset-4">Kelola tim →</a>
    </article>
    <article class="border-4 border-ink bg-white p-5 shadow-brutal-sm">
        <p class="font-mono text-xs font-bold uppercase">Sosial media</p>
        <p class="mt-5 font-display text-5xl">{{ number_format($totalSocialMedia) }}</p>
        <a href="{{ route('admin.content.index', ['type' => 'social-media']) }}" class="mt-2 inline-block font-mono text-xs font-bold underline underline-offset-4">Kelola sosial media →</a>
    </article>
</section>

<section class="mt-12">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="font-mono text-xs font-bold uppercase text-ink/60">Aktivitas terbaru</p>
            <h2 class="mt-2 font-display text-2xl tracking-tight md:text-3xl">PENGGUNA BARU</h2>
        </div>
        <p class="font-mono text-xs">{{ $users->count() }} akun terakhir</p>
    </div>
    <div class="mt-5 overflow-x-auto border-4 border-ink">
        <table class="w-full min-w-[620px] border-collapse text-left text-sm">
            <thead class="bg-ink font-mono text-xs uppercase text-paper">
                <tr>
                    <th class="px-4 py-4">Nama</th>
                    <th class="px-4 py-4">Email</th>
                    <th class="px-4 py-4">Peran</th>
                    <th class="px-4 py-4">Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-t-2 border-ink/20 odd:bg-white/50">
                        <td class="px-4 py-4 font-bold">{{ $user->name }}</td>
                        <td class="px-4 py-4">{{ $user->email }}</td>
                        <td class="px-4 py-4">
                            <span class="inline-block border-2 border-ink px-2 py-1 font-mono text-[10px] font-bold uppercase {{ $user->role === 'admin' ? 'bg-signal' : 'bg-paper' }}">
                                {{ $user->role === 'admin' ? 'Admin' : 'Pengguna' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-mono text-xs">{{ $user->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center">Belum ada pengguna terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<footer class="mt-10 border-t-4 border-ink pt-4 font-mono text-[10px] uppercase text-ink/60">
    PawTopia / Panel administrasi / {{ now()->format('Y') }}
</footer>
@endsection
