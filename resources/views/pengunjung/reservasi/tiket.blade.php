@extends('layouts.pengunjung')

@section('title', 'Reservasi Tiket Kolam Renang — Wisata Buken')
@section('body_bg', 'bg-white')

@php($footerVariant = 'tiket')

@section('content')
    <x-pengunjung.hero-reservasi image="images/hero-kolam-renang.png" height-class="h-[260px]" />

    <section class="mx-auto flex w-full max-w-[1360px] flex-col items-center gap-8 px-6 pb-16 pt-10">
        <x-pengunjung.stepper :current-step="2" />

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

            <form method="POST" action="{{ route('pengunjung.reservasi.tiket.store') }}" class="grid w-full grid-cols-1 gap-8 lg:grid-cols-12">
                @csrf

                {{-- Kolom Kiri: Pilihan Tiket & Form --}}
                <div class="flex flex-col gap-6 lg:col-span-8">
                    <div class="flex flex-col gap-4">
                        <h2 class="text-[18px] font-bold leading-7 text-[#111827]">Pilih Tiket</h2>

                        @php($selectedTiket = old('tiket_slug', 'tiket-dewasa'))
                        <div class="flex flex-col gap-3.5" id="tiket-options-group">
                            @foreach ($tiketOptions as $tiket)
                                @php($isDefault = $selectedTiket === $tiket['slug'])
                                <label
                                    class="tiket-card flex cursor-pointer items-center justify-between rounded-2xl p-[18px] transition {{ $isDefault ? 'border-2 border-[#16b8c4] bg-[#f0fbfc]' : 'border border-[#e5e7eb] bg-white hover:border-[#16b8c4]/50' }}"
                                    data-tiket-card
                                    data-tiket-name="{{ $tiket['nama'] }}"
                                    data-tiket-price="{{ $tiket['harga'] }}"
                                >
                                    <input
                                        type="radio"
                                        name="tiket_slug"
                                        value="{{ $tiket['slug'] }}"
                                        class="sr-only"
                                        @checked($isDefault)
                                    >
                                    <div class="flex items-center gap-3.5">
                                        <span class="tiket-radio flex size-5 shrink-0 items-center justify-center rounded-full border-2 {{ $isDefault ? 'border-[#16b8c4]' : 'border-[#d1d5db]' }}">
                                            <span class="tiket-radio-dot size-2.5 rounded-full bg-[#16b8c4] {{ $isDefault ? '' : 'hidden' }}"></span>
                                        </span>
                                        <div class="flex flex-col gap-0.5">
                                            <span class="text-[16px] font-bold leading-6 {{ $isDefault ? 'text-[#111827]' : 'text-[#1f2937]' }}">
                                                {{ $tiket['nama'] }}
                                            </span>
                                            <span class="text-[12px] leading-4 text-[#6b7280]">
                                                {{ $tiket['deskripsi'] }}
                                            </span>
                                        </div>
                                    </div>
                                    <span class="text-[18px] font-extrabold leading-7 text-[#286343]">
                                        Rp{{ number_format($tiket['harga'], 0, ',', '.') }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Input Tanggal, Jumlah, Nama, No. HP --}}
                    <div class="grid grid-cols-1 gap-4 pt-2 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label for="tanggal_kunjungan" class="text-[12px] font-bold leading-4 text-[#374151]">
                                Tanggal kunjungan <span class="text-[#ef4444]">*<em class="italic">(wajib diisi)</em></span>
                            </label>
                            <div class="relative">
                                <input
                                    id="tanggal_kunjungan"
                                    name="tanggal_kunjungan"
                                    type="date"
                                    value="{{ old('tanggal_kunjungan') }}"
                                    required
                                    class="h-11 w-full rounded-xl border border-[#e5e7eb] bg-white px-4 pr-10 text-[14px] text-[#374151] shadow-xs focus:border-[#16b8c4] focus:outline-none"
                                >
                                <img src="{{ asset('icons/calendar-input.svg') }}" alt="" class="pointer-events-none absolute right-3.5 top-1/2 size-5 -translate-y-1/2">
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-bold leading-4 text-[#374151]">Jumlah tiket</span>
                            <input type="hidden" name="jumlah_tiket" id="jumlah_tiket_input" value="{{ old('jumlah_tiket', 2) }}">
                            <div class="flex h-11 w-full items-center justify-between rounded-xl border border-[#e5e7eb] bg-white px-4 shadow-xs">
                                <button type="button" id="tiket-minus" aria-label="Kurangi jumlah tiket" class="px-2 py-1 text-[16px] font-medium text-[#9ca3af] transition hover:text-[#111827]">−</button>
                                <span id="tiket-qty-value" class="text-[14px] font-semibold text-[#374151]">{{ old('jumlah_tiket', 2) }}</span>
                                <button type="button" id="tiket-plus" aria-label="Tambah jumlah tiket" class="px-2 py-1 text-[16px] font-medium text-[#9ca3af] transition hover:text-[#111827]">+</button>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="nama_pemesan_tiket" class="text-[12px] font-bold leading-4 text-[#374151]">Nama pemesan</label>
                            <input
                                id="nama_pemesan_tiket"
                                name="nama_pemesan"
                                type="text"
                                value="{{ old('nama_pemesan') }}"
                                placeholder="Nama lengkap"
                                required
                                class="h-11 w-full rounded-xl border border-[#e5e7eb] bg-white px-4 text-[14px] text-[#374151] placeholder:text-[#9ca3af] shadow-xs focus:border-[#16b8c4] focus:outline-none"
                            >
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="no_hp_tiket" class="text-[12px] font-bold leading-4 text-[#374151]">No. HP</label>
                            <input
                                id="no_hp_tiket"
                                name="no_hp"
                                type="tel"
                                value="{{ old('no_hp') }}"
                                placeholder="08xx-xxxx-xxxx"
                                required
                                class="h-11 w-full rounded-xl border border-[#e5e7eb] bg-white px-4 text-[14px] text-[#374151] placeholder:text-[#9ca3af] shadow-xs focus:border-[#16b8c4] focus:outline-none"
                            >
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Card Peringatan & Otomatisasi Kode Reservasi --}}
                <aside class="lg:col-span-4">
                    <div class="flex flex-col rounded-[24px] border border-[#f3f4f6]/80 bg-[#f8faf9] p-[25px] shadow-xs">
                        <h3 class="text-[16px] font-bold leading-6 text-[#111827]">Peringatan!!</h3>

                        <div class="border-b border-[#e5e7eb] pt-5 pb-4">
                            <p class="text-[14px] font-medium leading-5 text-[#6b7280]">
                                Pembelian tiket kolam renang hanya dapat dilakukan melalui kasir di tempat (QRIS atau Tunai).
                            </p>
                        </div>

                        <div class="flex items-center justify-between border-b border-[#e5e7eb] py-3.5 text-[14px]">
                            <span id="tiket-summary-label" class="text-[#4b5563]">Tiket Dewasa × 2</span>
                            <span id="tiket-summary-total" class="font-extrabold text-[#286343]">Rp50.000</span>
                        </div>

                        <div class="pt-4 pb-6">
                            <p class="text-[15px] font-bold leading-6 text-[#374151]">
                                Silahkan datang ke Wisata Buken dan tunjukkan kode reservasi Anda ke kasir.
                            </p>
                        </div>

                        <button
                            type="submit"
                            class="flex w-full cursor-pointer items-center justify-center rounded-2xl bg-[#16b8c4] px-4 py-3.5 text-[15px] font-bold leading-6 text-white shadow-xs transition hover:bg-[#0e9aa7]"
                        >
                            Dapatkan Kode Reservasi
                        </button>

                        <a href="{{ route('home') }}" class="mt-3 text-center text-[13px] font-semibold text-[#6b7280] hover:text-[#111827]">
                            Kembali ke Beranda
                        </a>
                    </div>
                </aside>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const cards = document.querySelectorAll('[data-tiket-card]');
        const qtyDisplay = document.getElementById('tiket-qty-value');
        const qtyInput = document.getElementById('jumlah_tiket_input');
        const summaryLabel = document.getElementById('tiket-summary-label');
        const summaryTotal = document.getElementById('tiket-summary-total');

        let qty = Number(qtyInput.value || 2);
        const formatRupiah = (amount) => 'Rp' + new Intl.NumberFormat('id-ID').format(amount);

        const syncSummary = () => {
            const activeCard = Array.from(cards).find((card) => card.querySelector('input[type="radio"]').checked);
            if (!activeCard) return;
            const name = activeCard.dataset.tiketName;
            const price = Number(activeCard.dataset.tiketPrice || 0);
            summaryLabel.textContent = `${name} × ${qty}`;
            summaryTotal.textContent = formatRupiah(price * qty);
        };

        cards.forEach((card) => {
            const input = card.querySelector('input[type="radio"]');
            input.addEventListener('change', () => {
                cards.forEach((item) => {
                    const checked = item.querySelector('input[type="radio"]').checked;
                    item.classList.toggle('border-2', checked);
                    item.classList.toggle('border-[#16b8c4]', checked);
                    item.classList.toggle('bg-[#f0fbfc]', checked);
                    item.classList.toggle('border', !checked);
                    item.classList.toggle('border-[#e5e7eb]', !checked);
                    item.classList.toggle('bg-white', !checked);

                    const radio = item.querySelector('.tiket-radio');
                    const dot = item.querySelector('.tiket-radio-dot');
                    radio.classList.toggle('border-[#16b8c4]', checked);
                    radio.classList.toggle('border-[#d1d5db]', !checked);
                    dot.classList.toggle('hidden', !checked);
                });
                syncSummary();
            });
        });

        document.getElementById('tiket-minus')?.addEventListener('click', () => {
            if (qty > 1) {
                qty -= 1;
                qtyDisplay.textContent = String(qty);
                qtyInput.value = String(qty);
                syncSummary();
            }
        });
        document.getElementById('tiket-plus')?.addEventListener('click', () => {
            qty += 1;
            qtyDisplay.textContent = String(qty);
            qtyInput.value = String(qty);
            syncSummary();
        });

        syncSummary();
    });
</script>
@endpush
