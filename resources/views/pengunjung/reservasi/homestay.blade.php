@extends('layouts.pengunjung')

@section('title', 'Reservasi Homestay — Wisata Buken')
@section('body_bg', 'bg-[#f9fafb]')

@php($footerVariant = 'homestay')

@section('content')
    <x-pengunjung.hero-reservasi image="images/hero-homestay.png" height-class="min-h-[190px] py-6" />

    <section class="mx-auto flex w-full max-w-[1315px] flex-col gap-7 px-6 pb-16 pt-10 md:px-16">
        <x-pengunjung.stepper :current-step="2" />

        <div class="flex flex-wrap items-center justify-between gap-4">
            <x-pengunjung.category-tabs :active-tab="$activeTab" />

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

        <form id="homestay-booking-form" method="POST" action="{{ route('pengunjung.reservasi.homestay.store') }}" class="grid w-full grid-cols-1 gap-8 lg:grid-cols-12">
            @csrf

            {{-- Kolom Kiri: Pilihan Kamar & Form Tamu --}}
            <div class="flex flex-col gap-6 lg:col-span-7">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-[18px] font-bold leading-7 text-[#111827]">Pilih Kamar</h2>
                        <span class="rounded-full bg-[#d1fae5] px-2 py-0.5 text-[11px] font-semibold text-[#065f46]">
                            • Tersedia
                        </span>
                    </div>
                    <a href="#" class="text-[14px] font-medium text-[#16b8c4] hover:underline">
                        Lihat detail kamar
                    </a>
                </div>

                @php($selectedSlug = old('kamar_slug', 'pondok-anggrek'))
                <div class="flex flex-col gap-3" id="room-options-group">
                    @foreach ($homestayOptions as $room)
                        @php($isSelected = $selectedSlug === $room['slug'])
                        <label
                            class="flex cursor-pointer items-center justify-between rounded-xl p-[18px] transition {{ $isSelected ? 'border-2 border-[#16b8c4] bg-[#f2fbfc] shadow-xs' : 'border border-[#e5e7eb] bg-white hover:border-[#16b8c4]/50' }}"
                            data-room-card
                            data-room-name="{{ $room['nama'] }}"
                            data-room-price="{{ $room['harga'] }}"
                        >
                            <input
                                type="radio"
                                name="kamar_slug"
                                value="{{ $room['slug'] }}"
                                class="sr-only"
                                @checked($isSelected)
                            >
                            <div class="flex items-center gap-3.5">
                                @if ($isSelected)
                                    <span class="room-radio flex size-[18px] shrink-0 items-center justify-center rounded-full bg-[#16b8c4]">
                                        <img src="{{ asset('icons/radio-check.svg') }}" alt="" class="size-4">
                                    </span>
                                @else
                                    <span class="room-radio flex size-4 shrink-0 items-center justify-center rounded-full border border-[#6b7280] bg-white">
                                        <img src="{{ asset('icons/radio-check.svg') }}" alt="" class="hidden size-4">
                                    </span>
                                @endif

                                <img
                                    src="{{ asset($room['gambar']) }}"
                                    alt="{{ $room['nama'] }}"
                                    class="h-14 w-16 shrink-0 rounded-lg object-cover"
                                >

                                <div class="flex flex-col gap-0.5">
                                    <span class="text-[16px] font-bold leading-6 text-[#111827]">{{ $room['nama'] }}</span>
                                    <span class="text-[12px] leading-4 text-[#6b7280]">{{ $room['deskripsi'] }}</span>
                                </div>
                            </div>

                            <span class="text-right text-[16px] font-extrabold leading-6 {{ $isSelected ? 'text-[#1f664a]' : 'text-[#1f2937] font-bold' }}">
                                Rp{{ number_format($room['harga'], 0, ',', '.') }}
                            </span>
                        </label>
                    @endforeach
                </div>

                {{-- Form Input Tamu --}}
                <div class="flex flex-col gap-4 pt-3">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label for="check_in" class="text-[12px] font-semibold leading-4 text-[#374151]">
                                Check-in <span class="text-[#ef4444]">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    id="check_in"
                                    name="check_in"
                                    type="date"
                                    value="{{ old('check_in') }}"
                                    required
                                    class="w-full rounded-lg border border-[#d1d5db] bg-white py-3 pl-[13px] pr-10 text-[14px] text-[#1f2937] shadow-xs focus:border-[#16b8c4] focus:outline-none"
                                >
                                <img src="{{ asset('icons/calendar-homestay.svg') }}" alt="" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2">
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="check_out" class="text-[12px] font-semibold leading-4 text-[#374151]">
                                Check-out <span class="text-[#ef4444]">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    id="check_out"
                                    name="check_out"
                                    type="date"
                                    value="{{ old('check_out') }}"
                                    required
                                    class="w-full rounded-lg border border-[#d1d5db] bg-white py-3 pl-[13px] pr-10 text-[14px] text-[#1f2937] shadow-xs focus:border-[#16b8c4] focus:outline-none"
                                >
                                <img src="{{ asset('icons/calendar-homestay.svg') }}" alt="" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label for="jumlah_tamu" class="text-[12px] font-semibold leading-4 text-[#374151]">Jumlah tamu</label>
                            <input
                                id="jumlah_tamu"
                                name="jumlah_tamu"
                                type="number"
                                min="1"
                                max="10"
                                value="{{ old('jumlah_tamu', 2) }}"
                                required
                                class="w-full rounded-lg border border-[#d1d5db] bg-white px-[13px] py-[11px] text-[14px] text-[#1f2937] focus:border-[#16b8c4] focus:outline-none"
                            >
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="no_hp" class="text-[12px] font-semibold leading-4 text-[#374151]">No. HP</label>
                            <input
                                id="no_hp"
                                name="no_hp"
                                type="tel"
                                value="{{ old('no_hp') }}"
                                placeholder="08xx-xxxx-xxxx"
                                required
                                class="w-full rounded-lg border border-[#d1d5db] bg-white px-[13px] py-3 text-[14px] text-[#1f2937] placeholder:text-[#9ca3af] focus:border-[#16b8c4] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="nama_pemesan" class="text-[12px] font-semibold leading-4 text-[#374151]">Nama pemesan</label>
                        <input
                            id="nama_pemesan"
                            name="nama_pemesan"
                            type="text"
                            value="{{ old('nama_pemesan') }}"
                            placeholder="Nama lengkap"
                            required
                            class="w-full rounded-lg border border-[#d1d5db] bg-white px-[13px] py-3 text-[14px] text-[#1f2937] placeholder:text-[#9ca3af] focus:border-[#16b8c4] focus:outline-none"
                        >
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan Pesanan & Info Bayar di Tempat --}}
            <aside class="lg:col-span-5">
                <div class="flex flex-col rounded-2xl border border-[#f3f4f6] bg-white p-[25px] shadow-xs">
                    <h3 class="text-[18px] font-bold leading-7 text-[#111827]">Ringkasan Pesanan</h3>

                    <div class="flex flex-col gap-3.5 pt-5">
                        <div class="flex items-center justify-between text-[14px] leading-5">
                            <span id="summary-room-name" class="text-[#4b5563]">Pondok Anggrek</span>
                            <span id="summary-nights" class="font-bold text-[#111827]">2 malam</span>
                        </div>

                        <div class="flex items-center justify-between border-b border-[#f3f4f6] pb-4 text-[14px] leading-5">
                            <span class="text-[#4b5563]">Harga / malam</span>
                            <span id="summary-price-per-night" class="font-bold text-[#111827]">Rp450.000</span>
                        </div>

                        <div class="flex items-center justify-between pt-1 pb-4">
                            <span class="text-[16px] font-bold leading-6 text-[#374151]">Total</span>
                            <span id="summary-total-price" class="text-[20px] font-extrabold leading-7 text-[#1b6b50]">Rp900.000</span>
                        </div>
                    </div>

                    <div class="mb-5 rounded-xl bg-[#f0fbfc] px-4 py-3 text-[12px] leading-5 text-[#203c3f]">
                        Pembayaran dilakukan <strong>di tempat (kasir Wisata Buken)</strong> dengan metode <strong>QRIS</strong> atau <strong>Tunai</strong> menggunakan kode reservasi otomatis.
                    </div>

                    <button
                        type="submit"
                        class="flex w-full cursor-pointer items-center justify-center rounded-xl bg-[#16b8c4] px-4 py-3 text-[14px] font-bold leading-5 text-white shadow-xs transition hover:bg-[#0e9aa7]"
                    >
                        Buat Reservasi & Dapatkan Kode
                    </button>
                </div>
            </aside>
        </form>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const roomCards = document.querySelectorAll('[data-room-card]');
        const checkInInput = document.getElementById('check_in');
        const checkOutInput = document.getElementById('check_out');
        const summaryRoom = document.getElementById('summary-room-name');
        const summaryNights = document.getElementById('summary-nights');
        const summaryRate = document.getElementById('summary-price-per-night');
        const summaryTotal = document.getElementById('summary-total-price');

        const formatRupiah = (amount) => 'Rp' + new Intl.NumberFormat('id-ID').format(amount);

        const computeNights = () => {
            if (!checkInInput.value || !checkOutInput.value) return 2;
            const start = new Date(checkInInput.value);
            const end = new Date(checkOutInput.value);
            const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));
            return diffDays > 0 ? diffDays : 1;
        };

        const syncSummary = () => {
            const activeCard = Array.from(roomCards).find((card) => card.querySelector('input[type="radio"]').checked);
            if (!activeCard) return;

            const name = activeCard.dataset.roomName;
            const price = Number(activeCard.dataset.roomPrice || 0);
            const nights = computeNights();

            summaryRoom.textContent = name;
            summaryNights.textContent = `${nights} malam`;
            summaryRate.textContent = formatRupiah(price);
            summaryTotal.textContent = formatRupiah(price * nights);
        };

        roomCards.forEach((card) => {
            const input = card.querySelector('input[type="radio"]');
            input.addEventListener('change', () => {
                roomCards.forEach((item) => {
                    const checked = item.querySelector('input[type="radio"]').checked;
                    item.classList.toggle('border-2', checked);
                    item.classList.toggle('border-[#16b8c4]', checked);
                    item.classList.toggle('bg-[#f2fbfc]', checked);
                    item.classList.toggle('shadow-xs', checked);
                    item.classList.toggle('border', !checked);
                    item.classList.toggle('border-[#e5e7eb]', !checked);
                    item.classList.toggle('bg-white', !checked);

                    const radio = item.querySelector('.room-radio');
                    const icon = radio.querySelector('img');
                    if (checked) {
                        radio.className = 'room-radio flex size-[18px] shrink-0 items-center justify-center rounded-full bg-[#16b8c4]';
                        icon.classList.remove('hidden');
                    } else {
                        radio.className = 'room-radio flex size-4 shrink-0 items-center justify-center rounded-full border border-[#6b7280] bg-white';
                        icon.classList.add('hidden');
                    }
                });
                syncSummary();
            });
        });

        checkInInput?.addEventListener('change', syncSummary);
        checkOutInput?.addEventListener('change', syncSummary);
        syncSummary();
    });
</script>
@endpush
