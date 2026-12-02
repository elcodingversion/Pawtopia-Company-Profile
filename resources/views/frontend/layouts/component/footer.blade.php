    <!-- FOOTER -->
    <footer class="border-t-4 border-ink bg-paper">
        <div class="mx-auto grid max-w-6xl gap-10 px-5 py-12 md:grid-cols-3">
            <div id="tentang">
                <p class="font-display text-3xl tracking-tight">{{ $siteInfo->get('company_name', 'PawTopia') }}</p>
                <p class="mt-4 font-mono text-sm">{{ $siteInfo->get('company_description', 'Pet shop dan layanan adopsi hewan peliharaan.') }}</p>
                <p class="mt-3 max-w-xs text-sm">Berbasis di Purwakarta, Jawa Barat. Kami membantu keluarga menemukan
                    sahabat baru dan merawatnya dengan baik.</p>
            </div>

            <div>
                <p class="font-mono text-sm font-bold">Navigasi</p>
                <ul class="mt-4 space-y-2 font-mono text-sm">
                    <li><a href="#beranda" class="hover:underline underline-offset-4">Beranda</a></li>
                    <li><a href="{{ route('service') }}" class="hover:underline underline-offset-4">Layanan</a></li>
                    <li><a href="{{ route('service') }}#proses" class="hover:underline underline-offset-4">Proses</a></li>
                    <li><a href="{{ route('article') }}" class="hover:underline underline-offset-4">Artikel</a></li>
                    <li><a href="{{ route('aboutus') }}" class="hover:underline underline-offset-4">Tentang</a></li>
                    <li><a href="#kontak" class="hover:underline underline-offset-4">Kontak</a></li>
                </ul>
            </div>

            <div>
                <p class="font-mono text-sm font-bold">Kontak</p>
                <ul class="mt-4 space-y-2 font-mono text-sm">
                    <li><a href="mailto:{{ $siteInfo->get('contact_email', 'halo@pawtopia.id') }}" class="hover:underline underline-offset-4">{{ $siteInfo->get('contact_email', 'halo@pawtopia.id') }}</a>
                    </li>
                    <li><a href="{{ $siteInfo->get('contact_whatsapp_url', 'https://wa.me/6281234567890') }}"
                            class="hover:underline underline-offset-4">{{ $siteInfo->get('contact_phone', '0812-3456-7890') }}</a></li>
                    <li>{{ $siteInfo->get('company_location', 'Purwakarta, Jawa Barat, Indonesia') }}</li>
                </ul>
                <p class="mt-8 font-mono text-sm font-bold">Sosial Media</p>
                <ul class="mt-4 flex gap-3">
                    @foreach ($socialMedia as $account)
                        <li>
                            <a href="{{ $account->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $account->platform }}"
                                class="flex h-11 min-w-11 items-center justify-center border-4 border-ink px-2 font-mono text-xs font-bold hover:bg-ink hover:text-paper">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($account->platform, 0, 2)) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="border-t-4 border-ink">
            <div class="mx-auto max-w-6xl px-5 py-6 font-mono text-sm">
                <p>© 2026 PawTopia. Hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>
