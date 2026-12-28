@extends('layouts.admin')

@section('title', ($isEditing ? 'Ubah' : 'Tambah') . ' Reservasi — Admin Wisata Buken')
@section('heading', $isEditing ? 'Ubah Reservasi' : 'Tambah Reservasi')
@section('subheading', 'Isi detail pemesan dan layanan reservasi.')

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-[#e74434]/30 bg-[#f1ced6]/40 px-4 py-3 text-[13px] text-[#e74434]">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $isEditing ? route('admin.reservasi.update', $reservasi) : route('admin.reservasi.store') }}" class="max-w-3xl rounded-2xl border border-[#e5ecec] bg-white p-6 shadow-sm">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <input type="hidden" name="jenis" value="{{ old('jenis', $reservasi->jenis) }}">
        <input type="hidden" name="jumlah_tamu" value="{{ old('jumlah_tamu', $reservasi->jumlah_tamu) }}">

        <div class="grid gap-5 sm:grid-cols-2">
            <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                Nama pemesan
                <input name="nama_tamu" value="{{ old('nama_tamu', $reservasi->nama_tamu) }}" required maxlength="120" class="rounded-lg border border-[#d1d5db] px-3 py-2.5 text-[14px] font-normal">
            </label>
            <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                Nomor HP
                <input name="no_hp" value="{{ old('no_hp', $reservasi->no_hp) }}" maxlength="20" class="rounded-lg border border-[#d1d5db] px-3 py-2.5 text-[14px] font-normal">
            </label>
            <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                Pilih pondok
                <select name="nama_layanan" required class="rounded-lg border border-[#d1d5db] px-3 py-2.5 text-[14px] font-normal">
                    @foreach ($lodges as $lodgeName => $price)
                        <option value="{{ $lodgeName }}" @selected(old('nama_layanan', $reservasi->nama_layanan) === $lodgeName)>
                            {{ $lodgeName }} — Rp{{ number_format($price, 0, ',', '.') }} / malam
                        </option>
                    @endforeach
                </select>
            </label>
            <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                Tanggal reservasi / check-in
                <input type="date" name="tanggal_reservasi" value="{{ old('tanggal_reservasi', $reservasi->tanggal_reservasi?->format('Y-m-d')) }}" required class="rounded-lg border border-[#d1d5db] px-3 py-2.5 text-[14px] font-normal">
            </label>
            <label class="flex flex-col gap-1.5 text-[12px] font-semibold text-[#203c3f]">
                Tanggal check-out (homestay)
                <input type="date" name="tanggal_checkout" value="{{ old('tanggal_checkout', $reservasi->tanggal_checkout?->format('Y-m-d')) }}" class="rounded-lg border border-[#d1d5db] px-3 py-2.5 text-[14px] font-normal">
            </label>
        </div>

        <p class="mt-4 text-[12px] text-[#738487]">Total tagihan dihitung otomatis berdasarkan pondok yang dipilih dan lama menginap.</p>

        <div class="mt-6 flex flex-wrap gap-3">
            <button type="submit" class="rounded-lg bg-[#16b8c4] px-5 py-2.5 text-[13px] font-semibold text-white hover:bg-[#0e9aa7]">{{ $isEditing ? 'Simpan perubahan' : 'Buat reservasi' }}</button>
            <a href="{{ route('admin.reservasi.index') }}" class="rounded-lg border border-[#e5ecec] px-5 py-2.5 text-[13px] font-semibold text-[#5b6b6d]">Kembali</a>
        </div>
    </form>
@endsection
