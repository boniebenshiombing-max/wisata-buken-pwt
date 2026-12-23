@extends('layouts.pengunjung')

@section('title', 'Harga Tiket Kolam Renang — Wisata Buken')
@section('body_bg', 'bg-white')

@php($footerVariant = 'tiket')

@section('content')
    <x-pengunjung.hero-reservasi image="images/hero-kolam-renang.png" height-class="h-[260px]" />

    <section class="mx-auto flex w-full max-w-[1360px] flex-col items-center gap-8 px-6 pb-16 pt-10">
        <div class="flex w-full flex-col gap-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <x-pengunjung.category-tabs :active-tab="$activeTab" />

                {{-- Cek status kode reservasi --}}
                <form method="GET" action="{{ route('pengunjung.reservasi.cek') }}" class="flex items-center gap-2">
                    <input
                        type="text"
                        name="kode"
                        placeholder="Cek kode reservasi (BKN-...)"
                        class="h-10 w-56 rounded-xl border border-[#e5e7eb] bg-white px-3 text-[13px] text-[#111827] placeholder:text-[#9ca3af] focus:border-[#16b8c4] focus:outline-none"
                    >
                    <button type="submit" class="h-10 rounded-xl border border-[#16b8c4] px-4 text-[13px] font-semibold text-[#0e9aa7] transition hover:bg-[#f0fbfc]">
                        Cek Kode
                    </button>
                </form>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-[#e74434]/30 bg-[#f1ced6]/40 px-5 py-4 text-[13px] text-[#e74434]">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid w-full grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Kolom Kiri: Daftar Harga Tiket --}}
                <div class="flex flex-col gap-4 lg:col-span-8">
                    <h2 class="text-[18px] font-bold leading-7 text-[#111827]">Daftar Harga Tiket</h2>

                    <div class="flex flex-col gap-3.5">
                        @foreach ($tiketOptions as $tiket)
                            @if ($tiket['slug'] !== 'tiket-rombongan')
                                <div class="flex items-center justify-between rounded-2xl border border-[#e5e7eb] bg-white p-[18px]">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-[16px] font-bold leading-6 text-[#111827]">
                                            {{ $tiket['nama'] }}
                                        </span>
                                        <span class="text-[12px] leading-4 text-[#6b7280]">
                                            {{ $tiket['deskripsi'] }}
                                        </span>
                                    </div>
                                    <span class="shrink-0 text-[18px] font-extrabold leading-7 text-[#286343]">
                                        Rp{{ number_format($tiket['harga'], 0, ',', '.') }}
                                    </span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Kolom Kanan: Card Peringatan Pembelian di Tempat --}}
                <aside class="lg:col-span-4">
                    <div class="flex flex-col rounded-[24px] border border-[#f3f4f6]/80 bg-[#f8faf9] p-[25px] shadow-xs">
                        <h3 class="text-[16px] font-bold leading-6 text-[#111827]">Peringatan!!</h3>

                        <div class="border-b border-[#e5e7eb] pt-5 pb-4">
                            <p class="text-[14px] font-medium leading-5 text-[#6b7280]">
                                Pembelian tiket kolam renang hanya dapat dilakukan melalui kasir di tempat (QRIS atau Tunai).
                            </p>
                        </div>

                        <div class="pt-4 pb-6">
                            <p class="text-[15px] font-bold leading-6 text-[#374151]">
                                Silahkan datang langsung ke Wisata Buken untuk melakukan pembelian tiket di kasir.
                            </p>
                        </div>

                        <a
                            href="{{ route('pengunjung.reservasi.homestay') }}"
                            class="flex w-full items-center justify-center rounded-2xl bg-[#16b8c4] px-4 py-3.5 text-[15px] font-bold leading-6 text-white shadow-xs transition hover:bg-[#0e9aa7]"
                        >
                            Reservasi Penginapan
                        </a>

                        <a href="{{ route('home') }}" class="mt-3 text-center text-[13px] font-semibold text-[#6b7280] hover:text-[#111827]">
                            Kembali ke Beranda
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
