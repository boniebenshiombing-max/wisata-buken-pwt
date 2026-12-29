@props([
    'image' => 'images/hero-kolam-renang.png',
    'heightClass' => 'min-h-[170px] py-8 sm:h-[260px]',
])

<section class="relative flex w-full items-center overflow-hidden bg-[#286343] px-4 sm:px-6 md:px-10 {{ $heightClass }}">
    <div class="pointer-events-none absolute inset-0">
        <img src="{{ asset($image) }}" alt="Suasana Wisata Buken" class="size-full object-cover">
        <div class="absolute inset-0 bg-[#b2b2b2] mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[rgba(4,47,46,0.82)] via-[rgba(19,78,74,0.62)] to-[rgba(19,78,74,0.05)]"></div>
    </div>

    <div class="relative z-10 mx-auto flex w-full max-w-[1200px] flex-col gap-1.5 px-0 sm:gap-2 md:px-6">
        <h1 class="text-[26px] font-extrabold leading-tight tracking-[-0.9px] text-white sm:text-[32px] md:text-[36px] md:leading-[40px]">
            Reservasi
        </h1>
        <p class="max-w-[576px] text-[14px] leading-6 text-[#ecfdf5]/90 sm:text-[16px] md:text-[18px] md:leading-[28px]">
            Pesan penginapan dengan mudah sebelum berkunjung.
        </p>
    </div>
</section>
