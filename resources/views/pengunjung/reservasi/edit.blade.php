@extends('layouts.pengunjung')

@section('title', 'Ubah Reservasi ' . $reservasi->kode_reservasi . ' — Wisata Buken')
@section('body_bg', 'bg-[#f9fafb]')

@php($footerVariant = 'homestay')

@section('content')
    <x-pengunjung.hero-reservasi image="images/hero-homestay.png" height-class="min-h-[160px] py-6 sm:min-h-[190px]" />

    <section class="mx-auto flex w-full max-w-[900px] flex-col gap-5 px-4 pb-12 pt-6 sm:gap-7 sm:px-6 sm:pb-16 sm:pt-10">
        <x-pengunjung.stepper :current-step="3" />

        <div class="rounded-2xl border border-[#e5ecec] bg-white p-4 shadow-xs sm:p-8">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#738487] sm:text-[12px]">Kode {{ $reservasi->kode_reservasi }}</p>
            <h1 class="mt-1 text-[20px] font-extrabold text-[#203c3f] sm:text-[22px]">Ubah Detail Reservasi</h1>
            <p class="mt-2 text-[13px] text-[#738487]">Layanan: {{ $reservasi->nama_layanan }} ({{ ucfirst($reservasi->jenis) }}). Harga akan dihitung ulang setelah perubahan disimpan.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-[#e74434]/30 bg-[#f1ced6]/40 px-4 py-3 text-[13px] text-[#e74434]">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pengunjung.reservasi.update', ['kode' => $reservasi->kode_reservasi]) }}" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
                @csrf
                @method('PUT')

                <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                    Nama pemesan
                    <input name="nama_tamu" value="{{ old('nama_tamu', $reservasi->nama_tamu) }}" required maxlength="120" class="w-full rounded-lg border border-[#d1d5db] px-3 py-3 text-[14px] font-normal">
                </label>
                <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                    Nomor HP
                    <input name="no_hp" value="{{ old('no_hp', $reservasi->no_hp) }}" required maxlength="20" class="w-full rounded-lg border border-[#d1d5db] px-3 py-3 text-[14px] font-normal">
                </label>
                <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                    {{ $reservasi->jenis === 'homestay' ? 'Check-in' : 'Tanggal kunjungan' }}
                    <input type="date" name="tanggal_reservasi" value="{{ old('tanggal_reservasi', $reservasi->tanggal_reservasi?->format('Y-m-d')) }}" min="{{ today()->toDateString() }}" required class="w-full rounded-lg border border-[#d1d5db] px-3 py-3 text-[14px] font-normal">
                </label>

                @if ($reservasi->jenis === 'homestay')
                    <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                        Check-out
                        <input type="date" name="tanggal_checkout" value="{{ old('tanggal_checkout', $reservasi->tanggal_checkout?->format('Y-m-d')) }}" min="{{ $reservasi->tanggal_reservasi->copy()->addDay()->toDateString() }}" required class="w-full rounded-lg border border-[#d1d5db] px-3 py-3 text-[14px] font-normal">
                    </label>
                    <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                        Jumlah tamu
                        <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', $reservasi->jumlah_tamu) }}" min="1" max="10" required class="w-full rounded-lg border border-[#d1d5db] px-3 py-3 text-[14px] font-normal">
                    </label>
                @else
                    <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                        Jumlah tiket
                        <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', $reservasi->jumlah_tamu) }}" min="1" max="200" required class="w-full rounded-lg border border-[#d1d5db] px-3 py-3 text-[14px] font-normal">
                    </label>
                @endif

                <div class="flex flex-col-reverse gap-2.5 pt-2 sm:col-span-2 sm:flex-row sm:items-center sm:gap-3">
                    <a href="{{ route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi]) }}" class="flex w-full items-center justify-center rounded-xl border border-[#e5ecec] px-5 py-3 text-[13px] font-semibold text-[#5b6b6d] sm:w-auto">Kembali ke bukti</a>
                    <button type="submit" class="w-full cursor-pointer rounded-xl bg-[#16b8c4] px-5 py-3 text-[13px] font-bold text-white hover:bg-[#0e9aa7] sm:w-auto">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </section>
@endsection