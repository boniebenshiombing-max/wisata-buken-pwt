<header class="w-full border-b border-[#f3f4f6] bg-white px-6 md:px-10 py-4">
    <div class="mx-auto flex max-w-[1360px] items-center justify-between">
        <a href="{{ route('pengunjung.reservasi.tiket') }}" class="flex items-center gap-[10px]">
            <div class="flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white">
                <img src="{{ asset('images/logo-buken.jpg') }}" alt="Logo Wisata Buken" class="size-full object-contain">
            </div>
            <div class="flex flex-col gap-[3px] whitespace-nowrap">
                <span class="text-[18px] leading-normal text-[#203c3f]">Wisata Buken</span>
                <span class="text-[10px] leading-normal text-[#738487]">ALAM • AIR • ISTIRAHAT</span>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-8 text-[14px] leading-5" aria-label="Navigasi Pengunjung">
            <a href="{{ route('beranda') }}" class="text-[#4b5563] transition hover:text-[#286343]">Beranda</a>
            <a href="{{ route('facilities.index') }}" class="transition {{ request()->routeIs('facilities.*') ? 'font-bold text-[#286343]' : 'text-[#4b5563] hover:text-[#286343]' }}">Fasilitas</a>
            <a href="{{ route('pengunjung.reservasi.tiket') }}" class="transition {{ request()->routeIs('pengunjung.reservasi.tiket') || request()->routeIs('pengunjung.reservasi.index') ? 'font-bold text-[#286343]' : 'text-[#4b5563] hover:text-[#286343]' }}">Tiket Kolam</a>
            <a href="{{ route('pengunjung.reservasi.homestay') }}" class="transition {{ request()->routeIs('pengunjung.reservasi.homestay') ? 'font-bold text-[#286343]' : 'text-[#4b5563] hover:text-[#286343]' }}">Penginapan</a>
            <a href="{{ route('login') }}" class="text-[#4b5563] transition hover:text-[#286343]">Masuk</a>
        </nav>

        @if (! request()->routeIs('pengunjung.reservasi.homestay') && ! request()->routeIs('pengunjung.reservasi.tiket'))
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.reservasi.index') }}" class="hidden sm:inline-flex items-center rounded-lg border border-[#e5ecec] px-3 py-1.5 text-xs font-medium text-[#738487] transition hover:bg-[#f7f9fa]">
                    Panel Admin
                </a>
                <button type="button" aria-label="Buka Pencarian" class="p-2 text-[#4b5563] transition hover:opacity-80">
                    <img src="{{ asset('icons/search-header.svg') }}" alt="" class="size-5">
                </button>
            </div>
        @endif
    </div>
    <nav class="mt-3 flex items-center gap-4 overflow-x-auto border-t border-[#f3f4f6] pt-3 text-[13px] whitespace-nowrap md:hidden" aria-label="Navigasi Pengunjung Mobile">
        <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'font-bold text-[#286343]' : 'text-[#4b5563]' }}">Beranda</a>
        <a href="{{ route('facilities.index') }}" class="{{ request()->routeIs('facilities.*') ? 'font-bold text-[#286343]' : 'text-[#4b5563]' }}">Fasilitas</a>
        <a href="{{ route('pengunjung.reservasi.tiket') }}" class="{{ request()->routeIs('pengunjung.reservasi.tiket') ? 'font-bold text-[#286343]' : 'text-[#4b5563]' }}">Tiket Kolam</a>
        <a href="{{ route('pengunjung.reservasi.homestay') }}" class="{{ request()->routeIs('pengunjung.reservasi.homestay') ? 'font-bold text-[#286343]' : 'text-[#4b5563]' }}">Penginapan</a>
        <a href="{{ route('login') }}" class="text-[#4b5563]">Masuk</a>
    </nav>
</header>
