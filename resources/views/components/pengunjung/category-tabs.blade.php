@props(['activeTab' => 'tiket'])

<div class="flex w-full items-center gap-3 pt-2">
    <a href="{{ route('pengunjung.reservasi.tiket') }}"
       class="rounded-full px-6 py-2.5 text-[14px] leading-5 transition {{ $activeTab === 'tiket' ? 'bg-[#16b8c4] font-bold text-white shadow-xs' : 'bg-[#f3f4f6] font-semibold text-[#4b5563] hover:bg-[#e5e7eb]' }}">
        Tiket Kolam Renang
    </a>
    <a href="{{ route('pengunjung.reservasi.homestay') }}"
       class="rounded-full px-6 py-2.5 text-[14px] leading-5 transition {{ $activeTab === 'homestay' ? 'bg-[#16b8c4] font-bold text-white shadow-xs' : 'bg-[#f3f4f6] font-semibold text-[#4b5563] hover:bg-[#e5e7eb]' }}">
        Penginapan
    </a>
</div>
