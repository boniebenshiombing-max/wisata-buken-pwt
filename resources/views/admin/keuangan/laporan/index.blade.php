@extends('layouts.admin')

@section('title', 'Laporan Keuangan')
@section('heading', 'Laporan keuangan')
@section('subheading', 'Rekap pemasukan dan pengeluaran, siap diunduh ke Excel.')

@section('actions')
    <a href="{{ route('admin.keuangan.laporan.export', ['bulan' => $month]) }}" class="btn-primary btn-sm">⬇ Unduh Excel</a>
    <a href="{{ route('admin.keuangan.laporan.index', ['bulan' => $month]) }}" class="btn-secondary btn-sm">Muat ulang</a>
@endsection

@section('content')
    <style>
        .laporan-split {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: start;
        }
        @media (min-width: 1024px) {
            .laporan-split {
                grid-template-columns: 240px minmax(0, 1fr);
            }
        }
        .laporan-split .table-wrap {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
        }
        @media (min-width: 1024px) {
            .laporan-split .table-wrap {
                overflow-x: visible;
            }
        }
        .laporan-split .table {
            width: 100%;
            min-width: 0;
            table-layout: auto;
        }
    </style>

    <form action="{{ route('admin.keuangan.laporan.index') }}" method="GET" class="mb-4 flex flex-wrap items-end gap-2 rounded-2xl bg-white p-3 shadow-sm ring-1 ring-slate-100">
        <div>
            <label for="bulan" class="label">Bulan laporan</label>
            <input id="bulan" type="month" name="bulan" value="{{ $month }}" class="input">
        </div>
        <button type="submit" class="btn-primary">Tampilkan</button>
        <p class="ml-auto self-center text-xs text-slate-500">
            File Excel: <code class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px]">storage/app/private/keuangan/wisata-alam.xlsx</code>
            · {{ $excelExists ? 'sudah dibuat' : 'belum dibuat' }}
        </p>
    </form>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="stat-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pemasukan</p>
            <p class="mt-1 text-2xl font-extrabold text-brand-700"><x-money :amount="$income" /></p>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengeluaran</p>
            <p class="mt-1 text-2xl font-extrabold text-rose-600"><x-money :amount="$expense" /></p>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Laba bersih</p>
            <p class="mt-1 text-2xl font-extrabold text-slate-900"><x-money :amount="$profit" /></p>
        </div>
    </div>

    <div class="laporan-split mt-6">
        <section class="card min-w-0">
            <h2 class="text-sm font-bold text-slate-900">Per sumber</h2>
            <div class="mt-3 space-y-3">
                @forelse ($bySource as $source => $values)
                    <div class="rounded-xl bg-slate-50 p-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ ucfirst($source) }}</p>
                        @if ($values['income'] > 0)
                            <p class="mt-1 text-sm font-bold text-brand-700">+ <x-money :amount="$values['income']" /></p>
                        @endif
                        @if ($values['expense'] > 0)
                            <p class="text-sm font-bold text-rose-600">− <x-money :amount="$values['expense']" /></p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data pada bulan ini.</p>
                @endforelse
            </div>
        </section>

        <section class="min-w-0">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Rincian transaksi</h2>
                <span class="text-xs text-slate-500">{{ $entries->count() }} baris</span>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="whitespace-nowrap">Tanggal</th>
                            <th class="whitespace-nowrap">Jenis</th>
                            <th>Sumber</th>
                            <th>Keterangan</th>
                            <th class="whitespace-nowrap text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($entries as $entry)
                            <tr class="align-top">
                                <td class="whitespace-nowrap text-xs text-slate-500">{{ $entry->date->format('d M') }}</td>
                                <td class="whitespace-nowrap">
                                    <x-badge :color="$entry->type === 'pemasukan' ? 'brand' : 'rose'">{{ $entry->typeLabel() }}</x-badge>
                                </td>
                                <td class="text-xs">{{ $entry->sourceLabel() }}</td>
                                <td class="text-xs">
                                    <p class="font-medium text-slate-700">{{ $entry->description }}</p>
                                    <p class="font-mono text-[10px] text-slate-400">{{ $entry->reference }}</p>
                                </td>
                                <td class="whitespace-nowrap text-right text-sm font-semibold {{ $entry->type === 'pemasukan' ? 'text-brand-700' : 'text-rose-600' }}">
                                    {{ $entry->type === 'pemasukan' ? '+' : '−' }} <x-money :amount="$entry->amount" />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-sm text-slate-500">Belum ada transaksi pada bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="mt-6 rounded-2xl bg-brand-50 p-4 text-sm text-brand-900 ring-1 ring-brand-100">
        <p class="font-semibold">Bagaimana Excel bekerja?</p>
        <p class="mt-1 text-brand-800/80">
            Setiap kali transaksi tiket, reservasi lunas, atau pengeluaran disimpan, data langsung ditulis ke file
            <code class="rounded bg-white/70 px-1 py-0.5 text-[11px]">wisata-alam.xlsx</code>. Tombol <strong>Unduh Excel</strong> membuat ulang file dari database lalu mengunduhnya, jadi angkanya selalu sinkron.
        </p>
    </div>
@endsection