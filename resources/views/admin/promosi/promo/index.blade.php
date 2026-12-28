@extends('layouts.admin')

@section('title', 'Kelola Promo — Wisata Buken')
@section('heading', 'Kelola promo')
@section('subheading', 'Atur penawaran dan jadwal tayang promo untuk pengunjung.')

@section('actions')
    <a href="{{ route('admin.promosi.promo.create') }}"
       class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-[#0e9aa7] px-4 text-[13px] font-semibold text-white transition hover:bg-[#0b828e]">
        <x-icon name="plus" class="size-4" />
        <span>Tambah promo</span>
    </a>
@endsection

@section('content')
    {{-- Tampilan desktop (tabel) --}}
    <div class="hidden overflow-hidden rounded-2xl border border-[#e5ecec] bg-white md:block">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-[13px]">
                <thead class="border-b border-[#e5ecec] bg-[#f7faf9] text-[11px] font-semibold uppercase tracking-wider text-[#738487]">
                    <tr>
                        <th class="px-5 py-3.5">Promo</th>
                        <th class="px-4 py-3.5">Periode</th>
                        <th class="px-4 py-3.5 text-center">Urutan</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef3f3]">
                    @forelse ($promos as $promo)
                        @php
                            $period = match (true) {
                                $promo->starts_at && $promo->ends_at => $promo->starts_at->format('d M Y').' - '.$promo->ends_at->format('d M Y'),
                                (bool) $promo->starts_at => 'Mulai '.$promo->starts_at->format('d M Y'),
                                (bool) $promo->ends_at => 'Sampai '.$promo->ends_at->format('d M Y'),
                                default => 'Tanpa batas waktu',
                            };
                        @endphp
                        <tr class="hover:bg-[#fafcfc]">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $promo->imageUrl() }}" alt="{{ $promo->title }}"
                                         class="size-11 shrink-0 rounded-xl border border-[#e5ecec] object-cover">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <p class="font-semibold text-[#203c3f]">{{ $promo->title }}</p>
                                            @if ($promo->badge)
                                                <span class="rounded-full bg-[#e8f6f8] px-2 py-0.5 text-[10px] font-semibold text-[#0e9aa7]">{{ $promo->badge }}</span>
                                            @endif
                                        </div>
                                        @if ($promo->subtitle)
                                            <p class="truncate text-[12px] text-[#738487]">{{ $promo->subtitle }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-[12px] text-[#5b6b6d]">{{ $period }}</td>
                            <td class="px-4 py-3.5 text-center font-medium text-[#203c3f]">{{ $promo->sort_order }}</td>
                            <td class="px-4 py-3.5">
                                @if ($promo->is_active)
                                    <span class="inline-flex rounded-full bg-[#ebf5ee] px-2.5 py-1 text-[11px] font-semibold text-[#286343]">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-[#f1f5f9] px-2.5 py-1 text-[11px] font-semibold text-[#64748b]">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.promosi.promo.edit', $promo) }}"
                                       class="inline-flex h-8 items-center gap-1 rounded-lg border border-[#e5ecec] bg-white px-2.5 text-[12px] font-medium text-[#203c3f] hover:bg-[#f2f6f6]">
                                        <x-icon name="edit" class="size-3.5" />
                                        <span>Ubah</span>
                                    </a>
                                    <form action="{{ route('admin.promosi.promo.destroy', $promo) }}" method="POST"
                                          onsubmit="return confirm('Hapus promo ini?')">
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
                                Belum ada data promo. Klik <strong>Tambah promo</strong> untuk mulai menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tampilan HP (kartu) --}}
    <div class="grid gap-3 md:hidden">
        @forelse ($promos as $promo)
            @php
                $period = match (true) {
                    $promo->starts_at && $promo->ends_at => $promo->starts_at->format('d M Y').' - '.$promo->ends_at->format('d M Y'),
                    (bool) $promo->starts_at => 'Mulai '.$promo->starts_at->format('d M Y'),
                    (bool) $promo->ends_at => 'Sampai '.$promo->ends_at->format('d M Y'),
                    default => 'Tanpa batas waktu',
                };
            @endphp
            <div class="rounded-2xl border border-[#e5ecec] bg-white p-4">
                <div class="flex items-start gap-3">
                    <img src="{{ $promo->imageUrl() }}" alt="{{ $promo->title }}"
                         class="size-14 shrink-0 rounded-xl border border-[#e5ecec] object-cover">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold text-[#203c3f]">{{ $promo->title }}</p>
                            @if ($promo->is_active)
                                <span class="shrink-0 rounded-full bg-[#ebf5ee] px-2 py-0.5 text-[10px] font-semibold text-[#286343]">Aktif</span>
                            @else
                                <span class="shrink-0 rounded-full bg-[#f1f5f9] px-2 py-0.5 text-[10px] font-semibold text-[#64748b]">Nonaktif</span>
                            @endif
                        </div>
                        @if ($promo->badge)
                            <span class="mt-1 inline-flex rounded-full bg-[#e8f6f8] px-2 py-0.5 text-[10px] font-semibold text-[#0e9aa7]">{{ $promo->badge }}</span>
                        @endif
                        <p class="mt-1 text-[11px] text-[#738487]">{{ $period }}</p>
                    </div>
                </div>
                <p class="mt-3 text-[12px] leading-relaxed text-[#5b6b6d]">
                    {{ \Illuminate\Support\Str::limit($promo->description, 110) }}
                </p>
                <div class="mt-3 flex flex-wrap gap-2 border-t border-[#eef3f3] pt-3">
                    <a href="{{ route('admin.promosi.promo.edit', $promo) }}"
                       class="inline-flex h-9 flex-1 items-center justify-center gap-1 rounded-lg border border-[#e5ecec] text-[12px] font-semibold text-[#203c3f]">
                        <x-icon name="edit" class="size-3.5" />
                        <span>Ubah</span>
                    </a>
                    <form action="{{ route('admin.promosi.promo.destroy', $promo) }}" method="POST"
                          class="flex-1" onsubmit="return confirm('Hapus promo ini?')">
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
                Belum ada data promo.
            </div>
        @endforelse
    </div>

    @if ($promos->hasPages())
        <div class="pt-2">{{ $promos->links() }}</div>
    @endif
@endsection