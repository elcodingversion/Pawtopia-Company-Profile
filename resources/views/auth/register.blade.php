@extends('auth.layout')

@section('content')
<main class="grid min-h-screen lg:grid-cols-2">
    <section class="relative flex min-h-[38vh] flex-col justify-between overflow-hidden border-b-4 border-ink bg-signal p-6 md:p-10 lg:min-h-screen lg:border-b-0 lg:border-r-4">
        <a href="{{ route('home') }}" class="font-display text-2xl tracking-tight">PawTopia</a>
        <div class="relative z-10 py-10 lg:py-0">
            <p class="font-mono text-sm font-bold uppercase">Portal PawTopia / 02</p>
            <h1 class="mt-5 font-display text-5xl leading-[0.95] tracking-tight sm:text-7xl xl:text-8xl">
                TEMUKAN<br />SAHABAT<br />BARU.
            </h1>
            <p class="mt-6 max-w-md text-sm leading-6 md:text-base">
                Buat akun untuk mengikuti informasi dan layanan dari PawTopia.
            </p>
        </div>
        <p class="hidden font-mono text-xs lg:block">RAWAT DENGAN CINTA. ADOPSI DENGAN TANGGUNG JAWAB.</p>
        <span aria-hidden="true" class="absolute -bottom-16 -right-10 font-display text-[18rem] leading-none opacity-10">A</span>
    </section>

    <section class="flex items-center justify-center px-5 py-12 md:px-10 lg:px-14">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="font-mono text-xs font-bold uppercase underline underline-offset-4">← Kembali ke beranda</a>
            <p class="mt-12 font-mono text-xs font-bold uppercase text-ink/60">Bergabung bersama kami</p>
            <h2 class="mt-3 font-display text-4xl tracking-tight md:text-5xl">BUAT AKUN</h2>
            <p class="mt-3 text-sm">Lengkapi data berikut untuk memulai.</p>

            @if ($errors->any())
                <div role="alert" class="mt-6 border-4 border-ink bg-signal p-4 text-sm">
                    <p class="font-bold">Periksa kembali data Anda.</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="name" class="font-mono text-xs font-bold uppercase">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="mt-2 w-full border-4 border-ink bg-paper px-4 py-3 outline-none focus:bg-white" />
                </div>
                <div>
                    <label for="email" class="font-mono text-xs font-bold uppercase">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                        class="mt-2 w-full border-4 border-ink bg-paper px-4 py-3 outline-none focus:bg-white" />
                </div>
                <div>
                    <label for="password" class="font-mono text-xs font-bold uppercase">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                        class="mt-2 w-full border-4 border-ink bg-paper px-4 py-3 outline-none focus:bg-white" />
                </div>
                <div>
                    <label for="password_confirmation" class="font-mono text-xs font-bold uppercase">Ulangi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                        class="mt-2 w-full border-4 border-ink bg-paper px-4 py-3 outline-none focus:bg-white" />
                </div>
                <button type="submit"
                    class="w-full border-4 border-ink bg-ink px-5 py-4 font-mono font-bold text-paper shadow-brutal transition hover:translate-x-1 hover:translate-y-1 hover:shadow-none">
                    BUAT AKUN
                </button>
            </form>

            <p class="mt-10 border-t-4 border-ink pt-5 text-sm">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold underline underline-offset-4">Masuk di sini</a>
            </p>
        </div>
    </section>
</main>
@endsection
