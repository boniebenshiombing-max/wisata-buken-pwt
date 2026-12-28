@extends('layouts.admin')

@section('title', 'Reservasi Cepat — Admin Wisata Buken')
@section('heading', 'Reservasi Cepat & Tiket')
@section('subheading', 'Cari kode reservasi pengunjung dan konfirmasi pembayaran di tempat (QRIS atau Tunai).')

@section('content')

    @if (session('crud_sukses'))
        <div class="rounded-xl border border-[#286343]/20 bg-[#ebf5ee] px-4 py-3 text-[13px] font-medium text-[#286343]">
            {{ session('crud_sukses') }}
        </div>
    @endif

    @if (session('pembayaran_sukses'))
        <div class="rounded-xl border border-[#286343]/20 bg-[#ebf5ee] px-4 py-3 text-[13px] font-medium text-[#286343]">
            {{ session('pembayaran_sukses') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-[#e74434]/30 bg-[#f1ced6]/40 px-4 py-3 text-[13px] text-[#e74434]">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Pencarian kode reservasi / nama tamu dan filter status --}}
    <form method="GET" action="{{ route('admin.reservasi-tiket.index') }}" class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <label class="flex h-[42px] w-full sm:w-[340px] items-center gap-2 rounded-lg border border-[#e5ecec] bg-white px-3 focus-within:border-[#16b8c4]">
                <x-icon name="search" class="size-4 shrink-0 text-[#738487]" />
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari kode reservasi atau nama tamu..."
                    class="w-full bg-transparent text-[12px] text-[#203c3f] placeholder:text-[#98a7a9] focus:outline-none"
                >
            </label>

            <div class="relative">
                <select
                    name="status"
                    onchange="this.form.submit()"
                    aria-label="Filter status reservasi"
                    class="h-[42px] appearance-none rounded-lg border border-[#e5ecec] bg-white pl-3 pr-9 text-[12px] text-[#203c3f] focus:border-[#16b8c4] focus:outline-none"
                >
                    @foreach ($statusOptions as $option)
                        <option value="{{ $option }}" @selected($selectedStatus === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-[15px] -translate-y-1/2 text-[#738487]" />
            </div>

            <button type="submit" class="h-[42px] cursor-pointer rounded-lg bg-[#16b8c4] px-4 text-[12px] font-semibold text-white transition hover:bg-[#0e9aa7]">
                Cari
            </button>

            @if (filled($search) || ($selectedStatus && $selectedStatus !== 'Semua status'))
                <a href="{{ route('admin.reservasi-tiket.index') }}" class="text-[12px] font-medium text-[#0e9aa7] hover:underline">
                    Reset
                </a>
            @endif
        </div>
        <a href="{{ route('admin.reservasi-tiket.create') }}" class="inline-flex h-[42px] items-center rounded-lg bg-[#286343] px-4 text-[12px] font-semibold text-white transition hover:bg-[#245b3f]" style="color: #ffffff;">Tambah reservasi</a>
    </form>

    {{-- Tabel Tamu & Konfirmasi Pembayaran --}}
    <div class="overflow-x-auto rounded-xl bg-white shadow-[0_3px_16px_0_rgba(36,72,74,0.03)]">
        <div class="min-w-[780px]">
            <div class="flex h-11 items-center gap-4 bg-[#f2f6f6] px-5 text-[11px] font-semibold text-[#738487]">
                <div class="flex-1 min-w-0">Daftar Tamu & Kode Reservasi</div>
                <div class="w-[125px] shrink-0">Tanggal Reservasi</div>
                <div class="w-[110px] shrink-0">Total Tagihan</div>
                <div class="w-[155px] shrink-0">Status Reservasi</div>
                <div class="w-[180px] shrink-0">Pembayaran di Tempat</div>
            </div>

            @forelse ($reservasis as $item)
                @php($badge = $item->status_badge)
                <div class="flex min-h-[84px] items-center gap-4 border-b border-[#e5ecec] px-5 py-2.5 last:border-b-0">
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        <img
                            src="{{ asset($item->avatar_path) }}"
                            alt="{{ $item->nama_tamu }}"
                            class="h-[60px] w-[68px] shrink-0 rounded-[6px] object-cover"
                        >
                        <div class="min-w-0 flex flex-col gap-1">
                            <p class="truncate text-[13px] font-semibold text-[#203c3f]">
                                {{ $item->nama_tamu }}
                            </p>
                            <div class="flex flex-wrap items-center gap-2 text-[11px] text-[#738487]">
                                <span class="rounded bg-[#f2f6f6] px-1.5 py-0.5 font-mono font-semibold text-[#0e9aa7]">
                                    {{ $item->kode_reservasi }}
                                </span>
                                <span>• {{ $item->nama_layanan }}</span>
                            </div>
                        </div>
                    </div>

                    <p class="w-[125px] shrink-0 text-[12px] text-[#738487]">
                        {{ $item->tanggal_formatted }}
                    </p>

                    <p class="w-[110px] shrink-0 text-[12px] font-semibold text-[#203c3f]">
                        Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                    </p>

                    <div class="flex w-[155px] shrink-0 items-start">
                        <span class="inline-flex items-center gap-[5px] rounded-[6px] px-[9px] py-[5px] text-[11px] {{ $badge['bg'] }} {{ $badge['text'] }}">
                            <span class="size-[5px] rounded-[3px] {{ $badge['dot'] }}"></span>
                            <span>{{ $item->status }}</span>
                        </span>
                    </div>

                    <div class="flex w-[180px] shrink-0 flex-col items-start gap-2">
                        @if ($item->sudah_lunas)
                            <span class="inline-flex items-center gap-1.5 rounded-[6px] bg-[#ebf5ee] px-2.5 py-1 text-[11px] font-semibold text-[#286343]">
                                Lunas • {{ $item->metode_pembayaran }}
                            </span>
                        @elseif ($item->status === \App\Models\Reservasi::STATUS_DIBATALKAN)
                            <span class="text-[11px] text-[#98a7a9]">Tidak berlaku</span>
                        @else
                            <button
                                type="button"
                                class="open-bayar-modal cursor-pointer rounded-lg bg-[#16b8c4] px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-[#0e9aa7]"
                                data-action="{{ route('admin.reservasi-tiket.bayar', $item) }}"
                                data-kode="{{ $item->kode_reservasi }}"
                                data-nama="{{ $item->nama_tamu }}"
                                data-total="Rp{{ number_format($item->total_harga, 0, ',', '.') }}"
                            >
                                Konfirmasi Bayar
                            </button>
                        @endif
                        <div class="flex flex-wrap items-center gap-2 text-[11px]">
                            <a href="{{ route('admin.reservasi-tiket.edit', $item) }}" class="admin-reservation-edit-link inline-flex h-8 items-center rounded-md bg-white px-2.5 font-semibold text-[#0e9aa7] no-underline hover:bg-[#f0fbfc]" style="text-decoration: none;">Ubah</a>
                            @if ($item->status !== \App\Models\Reservasi::STATUS_DIBATALKAN)
                                <form method="POST" action="{{ route('admin.reservasi-tiket.destroy', $item) }}" style="margin: 0;" onsubmit="return confirm('Hapus reservasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-reservation-delete-button inline-flex h-8 items-center rounded-md px-2.5 font-semibold no-underline" style="text-decoration: none; white-space: nowrap;">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center text-[13px] text-[#738487]">
                    Belum ada data reservasi yang cocok dengan pencarian Anda.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Paginasi --}}
    <div class="flex flex-wrap items-center justify-between gap-4 px-2 sm:px-[22px] py-2">
        <p class="text-[12px] text-[#738487]">
            Menampilkan daftar tamu
        </p>

        <div class="flex items-center gap-2">
            @if ($reservasis->onFirstPage())
                <span class="flex size-8 items-center justify-center rounded-[6px] border border-[#e5ecec] opacity-55">
                    <x-icon name="arrow-left" class="size-3.5 text-[#738487]" />
                </span>
            @else
                <a href="{{ $reservasis->previousPageUrl() }}" aria-label="Halaman sebelumnya" class="flex size-8 items-center justify-center rounded-[6px] border border-[#e5ecec] bg-white hover:bg-[#f2f6f6]">
                    <x-icon name="arrow-left" class="size-3.5 text-[#203c3f]" />
                </a>
            @endif

            @foreach ($reservasis->getUrlRange(1, max(1, $reservasis->lastPage())) as $page => $url)
                @if ($page === $reservasis->currentPage())
                    <span class="flex size-8 items-center justify-center rounded-[6px] bg-[#16b8c4] text-[12px] font-semibold text-white">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="flex size-8 items-center justify-center rounded-[6px] border border-[#e5ecec] bg-white text-[12px] text-[#203c3f] hover:bg-[#f2f6f6]">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($reservasis->hasMorePages())
                <a href="{{ $reservasis->nextPageUrl() }}" aria-label="Halaman berikutnya" class="flex size-8 items-center justify-center rounded-[6px] border border-[#e5ecec] bg-white hover:bg-[#f2f6f6]">
                    <x-icon name="chevron-right" class="size-3.5 text-[#203c3f]" />
                </a>
            @else
                <span class="flex size-8 items-center justify-center rounded-[6px] border border-[#e5ecec] opacity-55">
                    <x-icon name="chevron-right" class="size-3.5 text-[#738487]" />
                </span>
            @endif
        </div>
    </div>

    {{-- Modal Konfirmasi Pembayaran QRIS / Tunai --}}
    <div id="modal-konfirmasi-bayar" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#203c3f]/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-lg">
            <div class="flex items-start justify-between gap-4 border-b border-[#e5ecec] pb-4">
                <div>
                    <h2 class="text-[18px] font-bold text-[#203c3f]">Konfirmasi Pembayaran di Tempat</h2>
                    <p id="modal-subtitle" class="mt-1 text-[12px] text-[#738487]"></p>
                </div>
                <button type="button" id="close-bayar-modal" class="cursor-pointer text-[18px] text-[#738487] hover:text-[#203c3f]">&times;</button>
            </div>

            <form id="form-konfirmasi-bayar" method="POST" action="" class="mt-5 flex flex-col gap-4">
                @csrf
                @method('PATCH')

                <div class="rounded-xl bg-[#f7f9fa] p-4 text-[13px]">
                    <div class="flex justify-between">
                        <span class="text-[#738487]">Kode Reservasi</span>
                        <span id="modal-kode" class="font-mono font-bold text-[#0e9aa7]"></span>
                    </div>
                    <div class="mt-2 flex justify-between">
                        <span class="text-[#738487]">Total Tagihan</span>
                        <span id="modal-total" class="text-[15px] font-extrabold text-[#286343]"></span>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <p class="text-[12px] font-semibold text-[#203c3f]">Pilih Metode Pembayaran</p>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#e5ecec] p-3 text-[13px] font-semibold text-[#203c3f] has-[:checked]:border-[#16b8c4] has-[:checked]:bg-[#f0fbfc] has-[:checked]:text-[#0e9aa7]">
                            <input type="radio" name="metode_pembayaran" value="QRIS" class="accent-[#16b8c4]" checked>
                            <span>QRIS</span>
                        </label>
                        <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#e5ecec] p-3 text-[13px] font-semibold text-[#203c3f] has-[:checked]:border-[#16b8c4] has-[:checked]:bg-[#f0fbfc] has-[:checked]:text-[#0e9aa7]">
                            <input type="radio" name="metode_pembayaran" value="Tunai" class="accent-[#16b8c4]">
                            <span>Tunai</span>
                        </label>
                    </div>
                </div>

                <div class="mt-2 flex justify-end gap-2">
                    <button type="button" id="cancel-bayar-modal" class="cursor-pointer rounded-xl border border-[#e5ecec] px-4 py-2 text-[13px] font-semibold text-[#738487] hover:bg-[#f7f9fa]">
                        Batal
                    </button>
                    <button type="submit" class="cursor-pointer rounded-xl bg-[#286343] px-5 py-2 text-[13px] font-semibold text-white transition hover:bg-[#245b3f]">
                        Tandai Lunas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('modal-konfirmasi-bayar');
            const form = document.getElementById('form-konfirmasi-bayar');
            const subtitle = document.getElementById('modal-subtitle');
            const modalKode = document.getElementById('modal-kode');
            const modalTotal = document.getElementById('modal-total');

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            document.querySelectorAll('.open-bayar-modal').forEach((btn) => {
                btn.addEventListener('click', () => {
                    form.action = btn.dataset.action;
                    subtitle.textContent = 'Atas nama ' + btn.dataset.nama;
                    modalKode.textContent = btn.dataset.kode;
                    modalTotal.textContent = btn.dataset.total;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            document.getElementById('close-bayar-modal')?.addEventListener('click', closeModal);
            document.getElementById('cancel-bayar-modal')?.addEventListener('click', closeModal);
            modal?.addEventListener('click', (event) => {
                if (event.target === modal) closeModal();
            });
        });
    </script>
@endsection
