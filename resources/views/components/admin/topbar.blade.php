@props(['breadcrumb' => 'Reservasi'])

<header class="flex h-20 w-full items-center justify-between border-b border-[#e5ecec] px-6 md:px-8"
        style="background-image: linear-gradient(90deg, rgba(234, 243, 232, 0.6) 0%, rgba(234, 243, 232, 0.6) 100%), linear-gradient(90deg, rgb(255, 255, 255) 0%, rgb(255, 255, 255) 100%);">
    <div class="flex items-center gap-[9px] text-[13px]">
        <span class="text-[#738487]">Ruang kelola</span>
        <img src="{{ asset('icons/chevron-right.svg') }}" alt="" class="size-[14px]">
        <span class="text-[#203c3f]">{{ $breadcrumb }}</span>
    </div>

    <div class="flex items-center gap-4 md:gap-5">
        <div class="hidden sm:flex items-center gap-2">
            <img src="{{ asset('icons/sun.svg') }}" alt="" class="size-5">
            <span class="text-[12px] text-[#738487]">Bogor, 26°C</span>
        </div>

        <div class="hidden sm:block h-[22px] w-px bg-[#e5ecec]"></div>

        <span class="hidden md:inline text-[12px] text-[#738487]">Sabtu, 24 Oktober 2026</span>

        <button type="button" aria-label="Notifikasi" class="relative flex size-9 items-center justify-center rounded-[10px] bg-[#f2f6f6] transition hover:bg-[#e8f6f7]">
            <img src="{{ asset('icons/bell.svg') }}" alt="" class="size-[19px]">
            <span class="absolute top-[7px] left-[23px] size-[6px] rounded-[3px] bg-[#f4a259]"></span>
        </button>
    </div>
</header>
