<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Wisata Buken — Liburan Seru di Banyumas')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen overflow-x-clip bg-white font-sans text-[#203c3f] antialiased">
    <header class="sticky top-0 z-40 border-b border-[#edf1ef] bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-[64px] max-w-[1280px] items-center justify-between gap-3 px-4 sm:h-[68px] sm:gap-5 sm:px-8">
            <a href="{{ route('beranda') }}" class="flex min-w-0 shrink-0 items-center gap-2 sm:gap-2.5" aria-label="Wisata Buken, beranda">
                <span class="grid size-9 shrink-0 place-items-center overflow-hidden rounded-xl bg-white sm:size-11">
                    <img src="{{ asset('images/logo-buken.jpg') }}" alt="Logo Wisata Buken" class="size-full object-contain">
                </span>
                <span class="leading-tight">
                    <span class="block whitespace-nowrap text-[15px] font-bold tracking-tight sm:text-[16px]">Wisata Buken</span>
                    <span class="mt-0.5 block whitespace-nowrap text-[8px] font-bold uppercase tracking-[0.14em] text-[#738487] sm:mt-1 sm:text-[9px] sm:tracking-[0.18em]">Alam · Air · Istirahat</span>
                </span>
            </a>

            <nav class="hidden items-center gap-7 text-[13px] font-semibold md:flex" aria-label="Navigasi utama">
                <a href="{{ route('beranda') }}" class="text-[#286343]">Beranda</a>
                <a href="#fasilitas" class="text-[#59676a] transition hover:text-[#286343]">Fasilitas</a>
                <a href="#reservasi" class="text-[#59676a] transition hover:text-[#286343]">Reservasi</a>
                <a href="#tentang" class="text-[#59676a] transition hover:text-[#286343]">Tentang Kami</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <label class="hidden h-9 items-center gap-2 rounded-lg bg-[#f3f6f5] px-3 text-[#738487] lg:flex">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    <input id="home-search" type="search" placeholder="Cari kamar atau fasilitas" aria-label="Cari kamar atau fasilitas" class="w-[165px] bg-transparent text-[11px] text-[#203c3f] outline-none placeholder:text-[#98a7a9]">
                </label>
                <a href="{{ route('login') }}" class="hidden text-[12px] font-semibold text-[#738487] hover:text-[#203c3f] sm:inline">Masuk</a>
                <a href="{{ route('pengunjung.reservasi.tiket') }}" class="whitespace-nowrap rounded-full bg-[#16b8c4] px-3.5 py-1.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-[#0e9aa7] sm:px-4 sm:py-2">Daftar</a>
                <button type="button" id="home-menu-toggle" class="grid size-9 shrink-0 place-items-center rounded-lg border border-[#e5ecec] text-[#203c3f] md:hidden" aria-label="Buka menu" aria-expanded="false">
                    <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>
        <nav id="home-mobile-menu" class="hidden border-t border-[#edf1ef] bg-white px-4 py-3 md:hidden" aria-label="Navigasi mobile">
            <div class="mx-auto flex max-w-[1280px] flex-col gap-1 text-[13px] font-semibold">
                <a class="rounded-lg px-3 py-2 hover:bg-[#f3f8f4]" href="{{ route('beranda') }}">Beranda</a>
                <a class="rounded-lg px-3 py-2 hover:bg-[#f3f8f4]" href="#fasilitas">Fasilitas</a>
                <a class="rounded-lg px-3 py-2 hover:bg-[#f3f8f4]" href="{{ route('facilities.index') }}">Detail Fasilitas &amp; Promo</a>
                <a class="rounded-lg px-3 py-2 hover:bg-[#f3f8f4]" href="#reservasi">Reservasi</a>
                <a class="rounded-lg px-3 py-2 hover:bg-[#f3f8f4]" href="{{ route('pengunjung.reservasi.tiket') }}">Tiket Kolam</a>
                <a class="rounded-lg px-3 py-2 hover:bg-[#f3f8f4]" href="#tentang">Tentang Kami</a>
                <a class="mt-1 rounded-lg border-t border-[#edf1ef] px-3 pt-3 pb-2 text-[#286343] hover:bg-[#f3f8f4] sm:hidden" href="{{ route('login') }}">Masuk</a>
            </div>
        </nav>
    </header>

    @if (session('status'))
        <div class="mx-auto max-w-[1280px] px-4 pt-4 sm:px-8">
            <div role="status" class="flex items-center gap-3 rounded-xl border border-[#c6e2d0] bg-[#f1f8f3] px-4 py-3 text-[13px] font-medium text-[#1f5136]">
                <svg viewBox="0 0 24 24" fill="none" class="size-4 shrink-0" aria-hidden="true"><path d="m5 12.5 4.3 4.2L19 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ session('status') }}
            </div>
        </div>
    @endif

    <main>@yield('content')</main>

    <footer id="tentang" class="bg-[#286343] text-white">
        <div class="mx-auto grid max-w-[1280px] grid-cols-1 gap-7 px-4 py-10 sm:grid-cols-2 sm:gap-9 sm:px-8 sm:py-12 md:grid-cols-[1.25fr_.8fr_1fr_.7fr]">
            <div>
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2.5">
                    <span class="grid size-11 shrink-0 place-items-center overflow-hidden rounded-xl bg-white p-0.5">
                        <img src="{{ asset('images/logo-buken.jpg') }}" alt="Logo Wisata Buken" class="size-full object-contain">
                    </span>
                    <span><span class="block text-[15px] font-bold">Wisata Buken</span><span class="block text-[8px] uppercase tracking-[0.18em] text-[#d1fae5]/75">Alam · Air · Istirahat</span></span>
                </a>
                <p class="mt-4 max-w-[290px] text-[12px] leading-5 text-[#d1fae5]/80">Wisata alam, rekreasi, dan kebersamaan di Banyumas. Tempat singgah yang tenang untuk keluarga.</p>
            </div>
            <div>
                <h2 class="text-[13px] font-bold">Menu</h2>
                <div class="mt-3 flex flex-col gap-2 text-[12px] text-[#d1fae5]/80">
                    <a href="{{ route('beranda') }}" class="hover:text-white">Beranda</a>
                    <a href="#fasilitas" class="hover:text-white">Fasilitas</a>
                    <a href="{{ route('pengunjung.reservasi.homestay') }}" class="hover:text-white">Reservasi</a>
                    <a href="{{ route('pengunjung.reservasi.tiket') }}" class="hover:text-white">Tiket kolam</a>
                </div>
            </div>
            <div>
                <h2 class="text-[13px] font-bold">Kontak</h2>
                <div class="mt-3 flex flex-col gap-2 text-[12px] text-[#d1fae5]/80">
                    <span>Kec. Sumbang, Banyumas</span><span>0812-0000-0000</span><span>info@wisatabuken.id</span>
                </div>
            </div>
            <div>
                <h2 class="text-[13px] font-bold">Ikuti Kami</h2>
                <div class="mt-3 flex gap-2 text-[11px] font-bold">
                    <a href="#tentang" aria-label="Instagram" class="grid size-9 place-items-center rounded-full bg-white/10 hover:bg-white/20">ig</a>
                    <a href="#tentang" aria-label="TikTok" class="grid size-9 place-items-center rounded-full bg-white/10 hover:bg-white/20">tt</a>
                    <a href="#tentang" aria-label="YouTube" class="grid size-9 place-items-center rounded-full bg-white/10 hover:bg-white/20">yt</a>
                </div>
            </div>
        </div>
        <div class="mx-auto max-w-[1280px] border-t border-white/15 px-4 py-4 text-[11px] text-[#d1fae5]/70 sm:px-8">© {{ now()->year }} Wisata Buken. All rights reserved.</div>
    </footer>

    @stack('scripts')
</body>
</html>
