@props(['pendingBadgeCount' => 5])

<aside class="hidden lg:flex w-[244px] shrink-0 self-stretch flex-col justify-between border-r border-[#e5ecec] px-5 pt-8 pb-6"
       style="background-image: linear-gradient(90deg, rgba(234, 243, 232, 0.6) 0%, rgba(234, 243, 232, 0.6) 100%), linear-gradient(90deg, rgb(255, 255, 255) 0%, rgb(255, 255, 255) 100%);">
    <div class="flex flex-col gap-10 w-full">
        {{-- Identitas Wisata Buken --}}
        <a href="{{ route('pengunjung.reservasi.tiket') }}" class="flex items-center gap-[10px]">
            <div class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#0e9aa7]">
                <img src="{{ asset('images/logo-wisata-buken.png') }}" alt="Logo Wisata Buken" class="h-[34px] w-[44px] object-cover">
            </div>
            <div class="flex flex-col gap-[3px] whitespace-nowrap">
                <span class="text-[18px] leading-normal text-[#203c3f]">Wisata Buken</span>
                <span class="text-[10px] leading-normal text-[#738487]">ALAM • AIR • ISTIRAHAT</span>
            </div>
        </a>

        {{-- Tautan navigasi --}}
        <nav class="flex flex-col gap-[7px] w-full" aria-label="Navigasi Admin">
            <p class="text-[10px] leading-normal text-[#98a7a9]">RUANG KELOLA</p>

            <a href="#" class="flex h-[46px] items-center gap-3 rounded-lg bg-white px-[14px] text-[14px] text-[#738487] transition hover:bg-[#f2f6f6]">
                <img src="{{ asset('icons/layout-dashboard.svg') }}" alt="" class="size-5 shrink-0">
                <span>Dashboard</span>
            </a>

            <a href="#" class="flex h-[46px] items-center gap-3 rounded-lg bg-white px-[14px] text-[14px] text-[#738487] transition hover:bg-[#f2f6f6]">
                <img src="{{ asset('icons/waves.svg') }}" alt="" class="size-5 shrink-0">
                <span>Kolam Renang</span>
            </a>

            <a href="#" class="flex h-[46px] items-center gap-3 rounded-lg bg-white px-[14px] text-[14px] text-[#738487] transition hover:bg-[#f2f6f6]">
                <img src="{{ asset('icons/house.svg') }}" alt="" class="size-5 shrink-0">
                <span>Homestay</span>
            </a>

            <a href="{{ route('admin.reservasi.index') }}" class="flex h-[46px] items-center gap-3 rounded-lg bg-[#ebf5ee] px-[14px] text-[14px] font-medium text-[#286343]">
                <img src="{{ asset('icons/calendar-days.svg') }}" alt="" class="size-5 shrink-0">
                <span>Reservasi</span>
                <span class="ml-auto flex h-[22px] w-6 items-center justify-center rounded-md bg-[#fff3e7] text-[11px] text-[#a8662e]">
                    {{ $pendingBadgeCount }}
                </span>
            </a>

            <a href="#" class="flex h-[46px] items-center gap-3 rounded-lg bg-white px-[14px] text-[14px] text-[#738487] transition hover:bg-[#f2f6f6]">
                <img src="{{ asset('icons/users.svg') }}" alt="" class="size-5 shrink-0">
                <span class="leading-tight">Jadwal<br>Karyawan</span>
            </a>

            <a href="#" class="flex h-[46px] items-center gap-3 rounded-lg bg-white px-[14px] text-[14px] text-[#738487] transition hover:bg-[#f2f6f6]">
                <img src="{{ asset('icons/wallet.svg') }}" alt="" class="size-5 shrink-0">
                <span>Pembayaran</span>
            </a>

            <a href="#" class="flex h-[46px] items-center gap-3 rounded-lg bg-white px-[14px] text-[14px] text-[#738487] transition hover:bg-[#f2f6f6]">
                <img src="{{ asset('icons/chart-no-axes-combined.svg') }}" alt="" class="size-5 shrink-0">
                <span>Laporan</span>
            </a>
        </nav>

        {{-- Pesan resort --}}
        <div class="flex flex-col gap-[10px] rounded-xl bg-[#ebf5ee] p-4">
            <img src="{{ asset('icons/sprout.svg') }}" alt="" class="size-6">
            <p class="text-[13px] font-semibold leading-[1.5] text-[#2c7143]">
                Hari yang baik dimulai dari pelayanan yang hangat.
            </p>
            <p class="text-[11px] text-[#286343]">Wisata Buken • Bogor</p>
        </div>
    </div>

    {{-- Akun administrator --}}
    <div class="flex flex-col gap-4 pt-6 w-full">
        <div class="h-px w-full bg-[#e5ecec]"></div>

        <div class="flex items-center gap-[10px]">
            <img src="{{ asset('icons/avatar-administrator.svg') }}" alt="Avatar Nadia Putri" class="size-9 shrink-0">
            <div class="flex min-w-0 flex-1 flex-col gap-1">
                <span class="truncate text-[13px] text-[#203c3f]">Nadia Putri</span>
                <span class="text-[11px] text-[#738487]">Administrator</span>
            </div>
            <img src="{{ asset('icons/chevrons-up-down.svg') }}" alt="" class="size-4 shrink-0">
        </div>

        <a href="{{ route('pengunjung.reservasi.tiket') }}" class="flex h-10 w-full items-center justify-center gap-[10px] rounded-lg border border-[#e5ecec] text-[13px] text-[#738487] transition hover:bg-white">
            <img src="{{ asset('icons/log-out.svg') }}" alt="" class="size-[17px]">
            <span>Keluar</span>
        </a>
    </div>
</aside>
