@props(['variant' => 'tiket'])

<footer class="w-full {{ $variant === 'homestay' ? 'bg-[#245b3f]' : 'bg-[#286343]' }} px-4 pt-10 pb-8 text-white sm:px-6 sm:pt-14 md:px-10">
    <div class="mx-auto flex max-w-[1280px] flex-col gap-8 px-0 sm:gap-10 sm:px-2 md:px-6">
        <div class="grid grid-cols-1 gap-7 border-b border-white/10 pb-8 sm:grid-cols-2 sm:gap-8 sm:pb-10 lg:grid-cols-4">
            <div>
                <p class="max-w-[260px] text-[12px] leading-[19.5px] text-[#d1fae5]/75">
                    Wisata alam, rekreasi, dan kebersamaan di Banyumas.
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <h4 class="text-[14px] font-bold tracking-[0.35px] text-white">Menu</h4>
                <ul class="flex flex-col gap-2 text-[12px] leading-4 text-[#d1fae5]/80">
                    <li><a href="{{ route('beranda') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('pengunjung.reservasi.tiket') }}" class="hover:text-white">Tiket Kolam Renang</a></li>
                    <li><a href="{{ route('pengunjung.reservasi.homestay') }}" class="hover:text-white">Reservasi</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white">Portal Pengelola</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-3">
                <h4 class="text-[14px] font-bold tracking-[0.35px] text-white">Kontak</h4>
                <div class="flex flex-col gap-1.5 text-[12px] leading-[19.5px] text-[#d1fae5]/80">
                    <p>Kec. Sumbang, Banyumas</p>
                    <p>[0812-0000-0000]</p>
                    <p>[info@wisatabuken.id]</p>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <h4 class="text-[14px] font-bold tracking-[0.35px] text-white">Ikuti Kami</h4>
                <div class="flex items-center gap-4 text-[12px] font-semibold text-[#d1fae5]/80">
                    <a href="#" class="hover:text-white">ig</a>
                    <a href="#" class="hover:text-white">tt</a>
                </div>
            </div>
        </div>

        <p class="text-center text-[12px] font-medium text-[#d1fae5]/60">
            © 2026 Wisata Buken. All rights reserved.
        </p>
    </div>
</footer>