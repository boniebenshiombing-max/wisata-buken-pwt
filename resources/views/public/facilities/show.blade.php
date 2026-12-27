@extends('layouts.pengunjung')

@section('title', $facility->name.' — Wisata Buken')

@section('content')
    <section class="px-4 py-8 sm:px-6 md:py-12">
        <div class="mx-auto max-w-[1100px]">
            <a href="{{ route('facilities.index') }}"
               class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#5b6b6d] transition hover:text-[#286343]">
                <x-icon name="arrow-left" class="size-4" />
                <span>Kembali ke semua fasilitas</span>
            </a>

            <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
                <div class="overflow-hidden rounded-2xl border border-[#e5ecec] bg-[#f2f6f6] lg:col-span-7">
                    <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }}"
                         class="aspect-[16/10] w-full object-cover">
                </div>

                <div class="lg:col-span-5">
                    @if ($facility->icon)
                        <span class="inline-flex rounded-full bg-[#ebf5ee] px-3 py-1 text-[11px] font-semibold text-[#286343]">
                            {{ $facility->icon }}
                        </span>
                    @endif

                    <h1 class="mt-3 text-[26px] font-extrabold leading-tight text-[#203c3f] sm:text-[32px]">
                        {{ $facility->name }}
                    </h1>

                    <p class="mt-4 whitespace-pre-line text-[14px] leading-relaxed text-[#5b6b6d] sm:text-[15px]">
                        {{ $facility->description }}
                    </p>

                    <div class="mt-6 flex flex-col gap-2.5 sm:flex-row lg:flex-col">
                        <a href="{{ route('pengunjung.reservasi.tiket') }}"
                           class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-[#286343] px-5 text-[13px] font-semibold text-white transition hover:bg-[#1f4f35]">
                            <x-icon name="ticket" class="size-4" />
                            <span>Reservasi Tiket Kolam</span>
                        </a>
                        <a href="{{ route('pengunjung.reservasi.homestay') }}"
                           class="inline-flex h-11 items-center justify-center gap-2 rounded-xl border border-[#dce5e5] bg-white px-5 text-[13px] font-semibold text-[#203c3f] transition hover:bg-[#f7faf9]">
                            <x-icon name="bed" class="size-4" />
                            <span>Cek Homestay Tersedia</span>
                        </a>
                    </div>
                </div>
            </div>

            @if ($others->isNotEmpty())
                <div class="mt-14 border-t border-[#e5ecec] pt-10">
                    <h2 class="text-[20px] font-extrabold text-[#203c3f]">Fasilitas lainnya</h2>
                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($others as $other)
                            <a href="{{ route('facilities.show', $other) }}"
                               class="group flex flex-col overflow-hidden rounded-2xl border border-[#e5ecec] bg-white transition hover:border-[#286343]/30 hover:shadow-sm">
                                <img src="{{ $other->imageUrl() }}" alt="{{ $other->name }}"
                                     class="aspect-[16/10] w-full object-cover">
                                <div class="p-4">
                                    <h3 class="text-[15px] font-bold text-[#203c3f] group-hover:text-[#286343]">
                                        {{ $other->name }}
                                    </h3>
                                    <p class="mt-1 text-[12px] text-[#5b6b6d]">
                                        {{ \Illuminate\Support\Str::limit($other->description, 80) }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection