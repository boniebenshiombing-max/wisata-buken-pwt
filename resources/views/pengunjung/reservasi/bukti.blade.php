@extends('layouts.pengunjung')

@section('title', 'Kode Reservasi ' . $reservasi->kode_reservasi . ' — Wisata Buken')
@section('body_bg', 'bg-[#f9fafb]')

@php($footerVariant = 'homestay')

@section('content')
    <x-pengunjung.hero-reservasi image="images/hero-homestay.png" height-class="min-h-[160px] py-6 sm:min-h-[190px]" />

    <section class="mx-auto flex w-full max-w-[1000px] flex-col gap-5 px-4 pb-12 pt-6 sm:gap-7 sm:px-6 sm:pb-16 sm:pt-10">
        <x-pengunjung.stepper :current-step="$reservasi->sudah_lunas ? 4 : 3" />

        @if (session('pembaruan_sukses'))
            <div class="rounded-xl border border-[#286343]/20 bg-[#ebf5ee] px-4 py-3 text-[13px] font-medium text-[#286343]">
                {{ session('pembaruan_sukses') }}
            </div>
        @endif
        @if ($errors->has('pembaruan'))
            <div class="rounded-xl border border-[#e74434]/30 bg-[#f1ced6]/40 px-4 py-3 text-[13px] text-[#e74434]">
                {{ $errors->first('pembaruan') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-[#e5ecec] bg-white shadow-xs">
            {{-- Header Status --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e5ecec] bg-[#f7f9fa] px-4 py-4 sm:gap-4 sm:px-6 sm:py-5">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#738487] sm:text-[12px]">
                        Bukti Kode Reservasi Wisata Buken
                    </p>
                    <h2 class="mt-1 text-[19px] font-extrabold text-[#203c3f] sm:text-[22px]">
                        @if ($reservasi->status === \App\Models\Reservasi::STATUS_DIBATALKAN)
                            Reservasi Dibatalkan
                        @else
                            {{ $reservasi->sudah_lunas ? 'Pembayaran Lunas di Tempat' : 'Menunggu Pembayaran di Kasir' }}
                        @endif
                    </h2>
                </div>

                @if ($reservasi->status === \App\Models\Reservasi::STATUS_DIBATALKAN)
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#f1ced6] px-3.5 py-1.5 text-[12px] font-bold text-[#e74434] sm:px-4 sm:text-[13px]">
                        <span class="size-2 rounded-full bg-[#e74434]"></span>
                        Dibatalkan
                    </span>
                @elseif ($reservasi->sudah_lunas)
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#ebf5ee] px-3.5 py-1.5 text-[12px] font-bold text-[#286343] sm:px-4 sm:text-[13px]">
                        <span class="size-2 rounded-full bg-[#286343]"></span>
                        Lunas ({{ $reservasi->metode_pembayaran }})
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#fff3e7] px-3.5 py-1.5 text-[12px] font-bold text-[#a8662e] sm:px-4 sm:text-[13px]">
                        <span class="size-2 rounded-full bg-[#a8662e]"></span>
                        Menunggu Pembayaran
                    </span>
                @endif
            </div>

            {{-- Blok Kode Reservasi Utama --}}
            <div class="flex flex-col items-center justify-between gap-4 border-b border-[#e5ecec] bg-[#f0fbfc] px-4 py-6 text-center sm:flex-row sm:px-6 sm:py-7 sm:text-left">
                <div class="min-w-0">
                    <p class="text-[12px] font-semibold text-[#0e9aa7]">KODE RESERVASI ANDA</p>
                    <p id="kode-reservasi-text" class="mt-1 break-all font-mono text-[22px] font-extrabold tracking-wider text-[#203c3f] sm:text-[28px]">
                        {{ $reservasi->kode_reservasi }}
                    </p>
                </div>

                <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:items-center sm:gap-3">
                    <button
                        type="button"
                        id="copy-kode-btn"
                        class="w-full cursor-pointer rounded-xl bg-[#16b8c4] px-5 py-2.5 text-[13px] font-bold text-white shadow-xs transition hover:bg-[#0e9aa7] sm:w-auto"
                    >
                        Salin Kode
                    </button>
                    <button
                        type="button"
                        onclick="window.print()"
                        class="w-full cursor-pointer rounded-xl border border-[#e5ecec] bg-white px-4 py-2.5 text-[13px] font-semibold text-[#203c3f] transition hover:bg-[#f7f9fa] sm:w-auto"
                    >
                        Cetak Bukti
                    </button>
                </div>
            </div>

            {{-- Rincian Reservasi & Panduan Pembayaran --}}
            <div class="grid grid-cols-1 gap-5 p-4 sm:gap-6 sm:p-6 md:grid-cols-12">
                @if (session('pembatalan_sukses'))
                    <div class="rounded-xl border border-[#286343]/20 bg-[#ebf5ee] px-4 py-3 text-[13px] font-medium text-[#286343] md:col-span-12">
                        {{ session('pembatalan_sukses') }}
                    </div>
                @endif

                @if ($errors->has('pembatalan'))
                    <div class="rounded-xl border border-[#e74434]/30 bg-[#f1ced6]/40 px-4 py-3 text-[13px] text-[#e74434] md:col-span-12">
                        {{ $errors->first('pembatalan') }}
                    </div>
                @endif

                <div class="flex flex-col gap-4 md:col-span-7">
                    <h3 class="text-[15px] font-bold text-[#111827]">Rincian Reservasi</h3>

                    <dl class="grid grid-cols-1 gap-x-4 gap-y-0.5 text-[13px] sm:grid-cols-2 sm:gap-y-3 sm:text-[14px]">
                        <dt class="text-[#738487]">Nama Pemesan</dt>
                        <dd class="mb-2.5 break-words font-semibold text-[#203c3f] sm:mb-0">{{ $reservasi->nama_tamu }}</dd>

                        <dt class="text-[#738487]">No. HP</dt>
                        <dd class="mb-2.5 break-words font-semibold text-[#203c3f] sm:mb-0">{{ $reservasi->no_hp ?? '-' }}</dd>

                        <dt class="text-[#738487]">Layanan</dt>
                        <dd class="mb-2.5 break-words font-semibold text-[#203c3f] sm:mb-0">
                            {{ $reservasi->nama_layanan }}
                            <span class="ml-1 text-[12px] font-normal text-[#738487]">({{ ucfirst($reservasi->jenis) }})</span>
                        </dd>

                        <dt class="text-[#738487]">Tanggal {{ $reservasi->jenis === 'homestay' ? 'Check-in' : 'Kunjungan' }}</dt>
                        <dd class="mb-2.5 font-semibold text-[#203c3f] sm:mb-0">{{ $reservasi->tanggal_formatted }}</dd>

                        @if ($reservasi->tanggal_checkout)
                            <dt class="text-[#738487]">Check-out</dt>
                            <dd class="mb-2.5 font-semibold text-[#203c3f] sm:mb-0">
                                {{ $reservasi->tanggal_checkout->locale('id')->translatedFormat('d F Y') }}
                            </dd>
                        @endif

                        <dt class="text-[#738487]">{{ $reservasi->jenis === 'homestay' ? 'Jumlah Tamu' : 'Jumlah Tiket' }}</dt>
                        <dd class="mb-2.5 font-semibold text-[#203c3f] sm:mb-0">{{ $reservasi->jumlah_tamu }} {{ $reservasi->jenis === 'homestay' ? 'orang' : 'tiket' }}</dd>

                        <dt class="text-[#738487]">Total Tagihan</dt>
                        <dd class="text-[17px] font-extrabold text-[#286343]">
                            Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}
                        </dd>
                    </dl>
                </div>

                <div class="flex flex-col justify-between gap-4 rounded-xl bg-[#f8faf9] p-4 sm:p-5 md:col-span-5">
                    <div class="flex flex-col gap-2.5">
                        @if ($reservasi->status === \App\Models\Reservasi::STATUS_DIBATALKAN)
                            <h3 class="text-[15px] font-bold text-[#e74434]">Reservasi ini sudah dibatalkan</h3>
                            <p class="text-[13px] leading-relaxed text-[#4b5563]">Pembayaran tidak perlu dilakukan. Silakan buat reservasi baru jika masih ingin berkunjung.</p>
                        @elseif ($reservasi->sudah_lunas)
                            <h3 class="text-[15px] font-bold text-[#203c3f]">Cara Pembayaran di Tempat</h3>
                            <p class="text-[13px] leading-relaxed text-[#286343]">
                                Pembayaran telah diterima oleh kasir melalui <strong>{{ $reservasi->metode_pembayaran }}</strong>
                                @if ($reservasi->dibayar_pada)
                                    pada {{ $reservasi->dibayar_pada->locale('id')->translatedFormat('d F Y, H:i') }}.
                                @endif
                                Selamat menikmati kunjungan di Wisata Buken!
                            </p>
                        @else
                            <h3 class="text-[15px] font-bold text-[#203c3f]">Cara Pembayaran di Tempat</h3>
                            <ol class="list-decimal space-y-1.5 pl-4 text-[13px] leading-relaxed text-[#4b5563]">
                                <li>Datang langsung ke lokasi <strong>Wisata Buken</strong>.</li>
                                <li>Sebutkan atau tunjukkan kode <strong>{{ $reservasi->kode_reservasi }}</strong> ke Admin/Kasir.</li>
                                <li>Lakukan pembayaran di tempat menggunakan <strong>QRIS</strong> atau <strong>Tunai</strong>.</li>
                            </ol>
                        @endif
                    </div>

                    <div class="flex flex-col gap-2 pt-2">
                        @if ($reservasi->status !== \App\Models\Reservasi::STATUS_DIBATALKAN)
                            <a href="{{ route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi]) }}"
                               class="flex w-full items-center justify-center rounded-xl border border-[#16b8c4] bg-white px-4 py-2.5 text-[13px] font-semibold text-[#0e9aa7] transition hover:bg-[#f0fbfc]">
                                Muat Ulang Status Pembayaran
                            </a>
                        @endif

                        @if ($reservasi->status === \App\Models\Reservasi::STATUS_MENUNGGU && ! $reservasi->sudah_lunas)
                            <a href="{{ route('pengunjung.reservasi.edit', ['kode' => $reservasi->kode_reservasi]) }}"
                               class="flex w-full items-center justify-center rounded-xl border border-[#16b8c4] bg-white px-4 py-2.5 text-[13px] font-semibold text-[#0e9aa7] transition hover:bg-[#f0fbfc]">
                                Ubah Detail Reservasi
                            </a>
                            <form method="POST" action="{{ route('pengunjung.reservasi.batalkan', ['kode' => $reservasi->kode_reservasi]) }}" onsubmit="return confirm('Batalkan reservasi ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full cursor-pointer rounded-xl border border-[#e74434] bg-white px-4 py-2.5 text-[13px] font-semibold text-[#e74434] transition hover:bg-[#fff5f5]">
                                    Batalkan Pemesanan
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('pengunjung.reservasi.homestay') }}"
                           class="flex w-full items-center justify-center rounded-xl bg-[#286343] px-4 py-2.5 text-[13px] font-semibold text-white transition hover:bg-[#245b3f]">
                            Buat Reservasi Lain
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.getElementById('copy-kode-btn')?.addEventListener('click', async function () {
        const kode = document.getElementById('kode-reservasi-text')?.textContent.trim();
        if (!kode) return;
        try {
            await navigator.clipboard.writeText(kode);
            const original = this.textContent;
            this.textContent = 'Kode Tersalin ✓';
            setTimeout(() => { this.textContent = original; }, 2000);
        } catch (_) {
            alert('Kode reservasi Anda: ' + kode);
        }
    });
</script>
@endpush
