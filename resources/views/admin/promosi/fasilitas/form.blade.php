@extends('layouts.admin')

@php
    $isEdit = $facility->exists;
@endphp

@section('title', ($isEdit ? 'Ubah Fasilitas' : 'Tambah Fasilitas').' — Wisata Buken')
@section('heading', $isEdit ? 'Ubah fasilitas' : 'Tambah fasilitas')
@section('subheading', 'Lengkapi informasi fasilitas wisata beserta foto pendukung.')

@section('actions')
    <a href="{{ route('admin.promosi.fasilitas.index') }}"
       class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-[#e5ecec] bg-white px-4 text-[13px] font-semibold text-[#203c3f] transition hover:bg-[#f2f6f6]">
        <x-icon name="arrow-left" class="size-4" />
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form action="{{ $isEdit ? route('admin.promosi.fasilitas.update', $facility) : route('admin.promosi.fasilitas.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl border border-[#e5ecec] bg-white p-5 sm:p-7">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="name" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">
                    Nama fasilitas <span class="text-[#e11d48]">*</span>
                </label>
                <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required maxlength="100"
                       placeholder="Contoh: Kolam Renang Alami"
                       class="h-11 w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">
                @error('name')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">
                    Deskripsi <span class="text-[#e11d48]">*</span>
                </label>
                <textarea id="description" name="description" rows="4" required maxlength="1000"
                          placeholder="Jelaskan keunggulan dan kegunaan fasilitas ini..."
                          class="w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 py-2.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">{{ old('description', $facility->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="icon" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">Label / kategori ikon</label>
                <input id="icon" name="icon" type="text" value="{{ old('icon', $facility->icon) }}" maxlength="40"
                       placeholder="Contoh: Kolam, Homestay, Gazebo"
                       class="h-11 w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">
                @error('icon')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">Urutan tampil</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="255"
                       value="{{ old('sort_order', $facility->sort_order ?? 0) }}"
                       class="h-11 w-full rounded-xl border border-[#dce5e5] bg-white px-3.5 text-[13px] text-[#203c3f] outline-none focus:border-[#0e9aa7] focus:ring-2 focus:ring-[#0e9aa7]/20">
                @error('sort_order')
                    <p class="mt-1 text-[12px] text-[#e11d48]">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="photo" class="mb-1.5 block text-[13px] font-semibold text-[#203c3f]">Foto fasilitas</label>
                @if ($facility->photo)
                    <div class="mb-3 flex items-center gap-3">
                        <img src="{{ asset('storage/'.$facility->photo) }}" alt="{{ $facility->name }}"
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
                           @checked(old('is_active', $facility->is_active ?? true))
                           class="size-4 rounded border-[#cbd5e1] text-[#0e9aa7] focus:ring-[#0e9aa7]">
                    <span>Tampilkan fasilitas ini di halaman pengunjung</span>
                </label>
            </div>
        </div>

        <div class="mt-7 flex flex-col-reverse gap-2.5 border-t border-[#eef3f3] pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.promosi.fasilitas.index') }}"
               class="inline-flex h-10 items-center justify-center rounded-xl border border-[#e5ecec] bg-white px-5 text-[13px] font-semibold text-[#5b6b6d] hover:bg-[#f2f6f6]">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#0e9aa7] px-5 text-[13px] font-semibold text-white transition hover:bg-[#0b828e]">
                {{ $isEdit ? 'Simpan perubahan' : 'Simpan fasilitas' }}
            </button>
        </div>
    </form>
@endsection