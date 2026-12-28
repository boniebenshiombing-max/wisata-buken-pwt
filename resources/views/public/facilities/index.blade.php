@extends('layouts.pengunjung')

@section('title', 'Fasilitas & Promo — Wisata Buken')

@section('content')
    {{-- Hero --}}
    <section class="border-b border-[#e5ecec] bg-gradient-to-b from-[#ebf5ee]/70 to-white px-4 py-10 sm:px-6 md:py-14">
        <div class="mx-auto max-w-[1200px]">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] text-[#286343] ring-1 ring-[#286343]/15">
                <x-icon name="sparkles" class="size-3.5" />
                <span>Fasilitas &amp; Promo</span>
            </span>
            <h1 class="mt-3 text-[26px] font-extrabold leading-tight tracking-tight text-[#203c3f] sm:text-[34px]">
                Fasilitas nyaman untuk liburan keluarga di Wisata Buken
            </h1>
            <p class="mt-2.5 max-w-2xl text-[14px] leading-relaxed text-[#5b6b6d] sm:text-[15px]">
                Kenali berbagai area wisata, penginapan, dan penawaran promo aktif sebelum merencanakan kunjunganmu.
            </p>
            <div class="mt-5 flex flex-wrap gap-2.5">
                <a href="{{ route('pengunjung.reservasi.tiket') }}"
                   class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#286343] px-5 text-[13px] font-semibold text-white transition hover:bg-[#1f4f35]">
                    <x-icon name="ticket" class="size-4" />
                    <span>Pesan Tiket Kolam</span>
                </a>
                <a href="{{ route('pengunjung.reservasi.homestay') }}"
                   class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#dce5e5] bg-white px-5 text-[13px] font-semibold text-[#203c3f] transition hover:bg-[#f7faf9]">
                    <x-icon name="bed" class="size-4" />
                    <span>Lihat Homestay</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Promo Aktif --}}
    @if ($promos->isNotEmpty())
        <section class="px-4 py-10 sm:px-6 md:py-12">
            <div class="mx-auto max-w-[1200px]">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#0e9aa7]">Penawaran Spesial</p>
                        <h2 class="mt-1 text-[22px] font-extrabold text-[#203c3f] sm:text-[26px]">Promo yang sedang berjalan</h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    @foreach ($promos as $promo)
                        @php
                            $period = match (true) {
                                $promo->starts_at && $promo->ends_at => $promo->starts_at->format('d M Y').' - '.$promo->ends_at->format('d M Y'),
                                (bool) $promo->starts_at => 'Mulai '.$promo->starts_at->format('d M Y'),
                                (bool) $promo->ends_at => 'Berlaku sampai '.$promo->ends_at->format('d M Y'),
                                default => 'Berlaku setiap hari',
                            };
                        @endphp
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-[#e5ecec] bg-white shadow-xs sm:flex-row">
                            <div class="relative h-44 w-full shrink-0 bg-[#f2f6f6] sm:h-auto sm:w-44">
                                <img src="{{ $promo->imageUrl() }}" alt="{{ $promo->title }}"
                                     class="h-full w-full object-cover">
                                @if ($promo->badge)
                                    <span class="absolute left-3 top-3 rounded-full bg-[#0e9aa7] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white">
                                        {{ $promo->badge }}
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col justify-between p-5">
                                <div>
                                    <h3 class="text-[17px] font-bold text-[#203c3f]">{{ $promo->title }}</h3>
                                    @if ($promo->subtitle)
                                        <p class="mt-0.5 text-[12px] font-semibold text-[#286343]">{{ $promo->subtitle }}</p>
                                    @endif
                                    <p class="mt-2.5 text-[13px] leading-relaxed text-[#5b6b6d]">{{ $promo->description }}</p>
                                </div>
                                <p class="mt-4 inline-flex items-center gap-1.5 text-[11px] font-medium text-[#738487]">
                                    <x-icon name="calendar" class="size-3.5 shrink-0 text-[#0e9aa7]" />
                                    <span>{{ $period }}</span>
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Daftar Fasilitas --}}
    <section class="bg-[#f7faf9] px-4 py-10 sm:px-6 md:py-14">
        <div class="mx-auto max-w-[1200px]">
            <div class="mb-6">
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#286343]">Jelajahi Area</p>
                <h2 class="mt-1 text-[22px] font-extrabold text-[#203c3f] sm:text-[26px]">Daftar fasilitas Wisata Buken</h2>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($facilities as $facility)
                    <a href="{{ route('facilities.show', $facility) }}"
                       class="group flex flex-col overflow-hidden rounded-2xl border border-[#e5ecec] bg-white transition hover:-translate-y-0.5 hover:border-[#286343]/30 hover:shadow-md">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#eef3f3]">
                            <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }}"
                                 class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @if ($facility->icon)
                                <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-semibold text-[#286343] shadow-xs">
                                    {{ $facility->icon }}
                                </span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-[17px] font-bold text-[#203c3f] group-hover:text-[#286343]">
                                {{ $facility->name }}
                            </h3>
                            <p class="mt-2 flex-1 text-[13px] leading-relaxed text-[#5b6b6d]">
                                {{ \Illuminate\Support\Str::limit($facility->description, 110) }}
                            </p>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#0e9aa7]">
                                <span>Lihat detail</span>
                                <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-0.5" />
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-[#e5ecec] bg-white px-6 py-12 text-center text-[14px] text-[#738487]">
                        Belum ada fasilitas yang ditampilkan saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection