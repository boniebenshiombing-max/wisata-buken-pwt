@props(['activeTab' => 'tiket'])

<div class="flex w-full flex-wrap items-center gap-2 pt-2 sm:w-auto sm:gap-3">
    <a href="{{ route('pengunjung.reservasi.tiket') }}"
       class="whitespace-nowrap rounded-full px-4 py-2 text-[13px] leading-5 transition sm:px-6 sm:py-2.5 sm:text-[14px] {{ $activeTab === 'tiket' ? 'bg-[#16b8c4] font-bold text-white shadow-xs' : 'bg-[#f3f4f6] font-semibold text-[#4b5563] hover:bg-[#e5e7eb]' }}">
        Tiket Kolam Renang
    </a>
    <a href="{{ route('pengunjung.reservasi.homestay') }}"
       class="whitespace-nowrap rounded-full px-4 py-2 text-[13px] leading-5 transition sm:px-6 sm:py-2.5 sm:text-[14px] {{ $activeTab === 'homestay' ? 'bg-[#16b8c4] font-bold text-white shadow-xs' : 'bg-[#f3f4f6] font-semibold text-[#4b5563] hover:bg-[#e5e7eb]' }}">
        Reservasi
    </a>
</div>
