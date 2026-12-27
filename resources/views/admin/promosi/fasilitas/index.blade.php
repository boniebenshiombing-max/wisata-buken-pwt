@extends('layouts.admin')

@section('title', 'Kelola Fasilitas — Wisata Buken')
@section('heading', 'Kelola fasilitas')
@section('subheading', 'Fasilitas yang aktif akan ditampilkan di halaman pengunjung.')

@section('actions')
    <div class="flex flex-wrap items-center gap-2">
        @if (Route::has('facilities.index'))
            <a href="{{ route('facilities.index') }}" target="_blank"
               class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-[#e5ecec] bg-white px-4 text-[13px] font-semibold text-[#203c3f] transition hover:bg-[#f2f6f6]">
                <x-icon name="eye" class="size-4" />
                <span>Lihat publik</span>
            </a>
        @endif

        <a href="{{ route('admin.promosi.fasilitas.create') }}"
           class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-[#0e9aa7] px-4 text-[13px] font-semibold text-white transition hover:bg-[#0b828e]">
            <x-icon name="plus" class="size-4" />
            <span>Tambah fasilitas</span>
        </a>
    </div>
@endsection

@section('content')
    {{-- Tampilan desktop (tabel) --}}
    <div class="hidden overflow-hidden rounded-2xl border border-[#e5ecec] bg-white md:block">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-[13px]">
                <thead class="border-b border-[#e5ecec] bg-[#f7faf9] text-[11px] font-semibold uppercase tracking-wider text-[#738487]">
                    <tr>
                        <th class="px-5 py-3.5">Fasilitas</th>
                        <th class="px-4 py-3.5">Deskripsi</th>
                        <th class="px-4 py-3.5 text-center">Urutan</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef3f3]">
                    @forelse ($facilities as $facility)
                        <tr class="hover:bg-[#fafcfc]">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }}"
                                         class="size-11 shrink-0 rounded-xl border border-[#e5ecec] object-cover">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-[#203c3f]">{{ $facility->name }}</p>
                                        <p class="truncate font-mono text-[11px] text-[#738487]">/{{ $facility->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="max-w-[260px] px-4 py-3.5 text-[12px] leading-relaxed text-[#5b6b6d]">
                                {{ \Illuminate\Support\Str::limit($facility->description, 90) }}
                            </td>
                            <td class="px-4 py-3.5 text-center font-medium text-[#203c3f]">
                                {{ $facility->sort_order }}
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($facility->is_active)
                                    <span class="inline-flex rounded-full bg-[#ebf5ee] px-2.5 py-1 text-[11px] font-semibold text-[#286343]">Tampil</span>
                                @else
                                    <span class="inline-flex rounded-full bg-[#f1f5f9] px-2.5 py-1 text-[11px] font-semibold text-[#64748b]">Disembunyikan</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if (Route::has('facilities.show'))
                                        <a href="{{ route('facilities.show', $facility) }}" target="_blank"
                                           class="inline-flex h-8 items-center gap-1 rounded-lg border border-[#e5ecec] bg-white px-2.5 text-[12px] font-medium text-[#203c3f] hover:bg-[#f2f6f6]">
                                            <x-icon name="eye" class="size-3.5" />
                                            <span>Lihat</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.promosi.fasilitas.edit', $facility) }}"
                                       class="inline-flex h-8 items-center gap-1 rounded-lg border border-[#e5ecec] bg-white px-2.5 text-[12px] font-medium text-[#203c3f] hover:bg-[#f2f6f6]">
                                        <x-icon name="edit" class="size-3.5" />
                                        <span>Ubah</span>
                                    </a>
                                    <form action="{{ route('admin.promosi.fasilitas.destroy', $facility) }}" method="POST"
                                          onsubmit="return confirm('Hapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex h-8 cursor-pointer items-center gap-1 rounded-lg border border-[#fecdd3] bg-[#fff1f2] px-2.5 text-[12px] font-medium text-[#e11d48] hover:bg-[#ffe4e6]">
                                            <x-icon name="trash" class="size-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-[13px] text-[#738487]">
                                Belum ada data fasilitas. Klik <strong>Tambah fasilitas</strong> untuk mulai menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tampilan HP (kartu) --}}
    <div class="grid gap-3 md:hidden">
        @forelse ($facilities as $facility)
            <div class="rounded-2xl border border-[#e5ecec] bg-white p-4">
                <div class="flex items-start gap-3">
                    <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }}"
                         class="size-14 shrink-0 rounded-xl border border-[#e5ecec] object-cover">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold text-[#203c3f]">{{ $facility->name }}</p>
                            @if ($facility->is_active)
                                <span class="shrink-0 rounded-full bg-[#ebf5ee] px-2 py-0.5 text-[10px] font-semibold text-[#286343]">Tampil</span>
                            @else
                                <span class="shrink-0 rounded-full bg-[#f1f5f9] px-2 py-0.5 text-[10px] font-semibold text-[#64748b]">Nonaktif</span>
                            @endif
                        </div>
                        <p class="mt-0.5 font-mono text-[11px] text-[#738487]">Urutan {{ $facility->sort_order }} · /{{ $facility->slug }}</p>
                    </div>
                </div>
                <p class="mt-3 text-[12px] leading-relaxed text-[#5b6b6d]">
                    {{ \Illuminate\Support\Str::limit($facility->description, 110) }}
                </p>
                <div class="mt-3 flex flex-wrap gap-2 border-t border-[#eef3f3] pt-3">
                    <a href="{{ route('admin.promosi.fasilitas.edit', $facility) }}"
                       class="inline-flex h-9 flex-1 items-center justify-center gap-1 rounded-lg border border-[#e5ecec] text-[12px] font-semibold text-[#203c3f]">
                        <x-icon name="edit" class="size-3.5" />
                        <span>Ubah</span>
                    </a>
                    <form action="{{ route('admin.promosi.fasilitas.destroy', $facility) }}" method="POST"
                          class="flex-1" onsubmit="return confirm('Hapus fasilitas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-1 rounded-lg border border-[#fecdd3] bg-[#fff1f2] text-[12px] font-semibold text-[#e11d48]">
                            <x-icon name="trash" class="size-3.5" />
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-[#e5ecec] bg-white px-5 py-8 text-center text-[13px] text-[#738487]">
                Belum ada data fasilitas.
            </div>
        @endforelse
    </div>

    @if ($facilities->hasPages())
        <div class="pt-2">{{ $facilities->links() }}</div>
    @endif
@endsection