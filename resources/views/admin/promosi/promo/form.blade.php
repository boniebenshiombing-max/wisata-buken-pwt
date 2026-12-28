@extends('layouts.admin')

@php
    $isEdit = $promo->exists;
@endphp

@section('title', ($isEdit ? 'Ubah Promo' : 'Tambah Promo').' — Wisata Buken')
@section('heading', $isEdit ? 'Ubah promo' : 'Tambah promo')
@section('subheading', 'Atur judul, masa berlaku, dan foto banner promo.')

@section('actions')
    <a href="{{ route('admin.promosi.promo.index') }}"
       class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-[#e5ecec] bg-white px-4 text-[13px] font-semibold text-[#203c3f] transition hover:bg-[#f2f6f6]">
        <x-icon name="arrow-left" class="size-4" />
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ $isEdit ? route('admin.promosi.promo.update', $promo) : route('admin.promosi.promo.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl border border-[#e5ecec] bg-white p-5 sm:p-7">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="title" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">
                    Judul promo <span class="text-[#e11d48]">*</span>
                </label>
                <input id="title" name="title" type="text" value="{{ old('title', $promo->title) }}" required maxlength="120"
                       placeholder="Contoh: Promo Liburan Keluarga"
                       class="h-11 w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">
                @error('title')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subtitle" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">Subjudul</label>
                <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $promo->subtitle) }}" maxlength="120"
                       placeholder="Contoh: Hemat untuk kunjungan rombongan"
                       class="h-11 w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">
                @error('subtitle')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="badge" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">Label / badge</label>
                <input id="badge" name="badge" type="text" value="{{ old('badge', $promo->badge) }}" maxlength="40"
                       placeholder="Contoh: Populer, Terbaru, Diskon"
                       class="h-11 w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">
                @error('badge')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">
                    Deskripsi <span class="text-[#e11d48]">*</span>
                </label>
                <textarea id="description" name="description" rows="4" required maxlength="1000"
                          placeholder="Tuliskan detail dan syarat promo..."
                          class="w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 py-2.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">{{ old('description', $promo->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="starts_at" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">Tanggal mulai</label>
                <input id="starts_at" name="starts_at" type="date"
                       value="{{ old('starts_at', $promo->starts_at?->format('Y-m-d')) }}"
                       class="h-11 w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">
                @error('starts_at')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="ends_at" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">Tanggal berakhir</label>
                <input id="ends_at" name="ends_at" type="date"
                       value="{{ old('ends_at', $promo->ends_at?->format('Y-m-d')) }}"
                       class="h-11 w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">
                @error('ends_at')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">Urutan tampil</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="255"
                       value="{{ old('sort_order', $promo->sort_order ?? 0) }}"
                       class="h-11 w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">
                @error('sort_order')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="photo" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">Foto banner promo</label>
                @if ($promo->photo)
                    <div class="mb-3 flex items-center gap-3">
                        <img src="{{ asset('storage/'.$promo->photo) }}" alt="{{ $promo->title }}"
                             class="h-20 w-28 rounded-xl border border-[#e5ecec] object-cover">
                        <span class="text-[12px] text-[#738487]">Foto saat ini. Pilih file baru jika ingin mengganti.</span>
                    </div>
                @endif
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full rounded-xl border border-[#dce5e5] bg-[#f7faf9] px-3 py-2 text-[12px] text-[#5b6b6d] file:mr-3 file:rounded-lg file:border-0 file:bg-[#0e9aa7] file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-white">
                <p class="mt-1 text-[11px] text-[#738487]">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
                @error('photo')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex cursor-pointer items-center gap-2.5 text-[13px] font-medium text-[#203c3f]">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $promo->is_active ?? true))
                           class="size-4 rounded border-[#cbd5e1] text-[#0e9aa7] focus:ring-[#0e9aa7]">
                    <span>Aktifkan promo ini</span>
                </label>
            </div>
        </div>

        <div class="mt-7 flex flex-col-reverse gap-2.5 border-t border-[#eef3f3] pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.promosi.promo.index') }}"
               class="inline-flex h-10 items-center justify-center rounded-xl border border-[#e5ecec] bg-white px-5 text-[13px] font-semibold text-[#5b6b6d] hover:bg-[#f2f6f6]">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#0e9aa7] px-5 text-[13px] font-semibold text-white transition hover:bg-[#0b828e]">
                {{ $isEdit ? 'Simpan perubahan' : 'Simpan promo' }}
            </button>
        </div>
    </form>
@endsection