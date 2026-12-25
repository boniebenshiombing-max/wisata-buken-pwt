@extends('layouts.admin')

@section('title', 'Transaksi Tiket')
@section('heading', 'Transaksi tiket')
@section('subheading', 'Penjualan tiket kolam di kasir. Setiap transaksi otomatis masuk ke laporan & Excel.')

@section('actions')
    <a href="{{ route('admin.keuangan.transaksi.create') }}" class="btn-primary btn-sm">+ Jual tiket</a>
    <a href="{{ route('admin.keuangan.laporan.index') }}" class="btn-secondary btn-sm">Laporan</a>
@endsection

@section('content')
    <div class="mb-4 grid gap-4 sm:grid-cols-3">
        <div class="stat-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total penjualan (filter)</p>
            <p class="mt-1 text-xl font-extrabold text-brand-700"><x-money :amount="$total" /></p>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tiket terjual</p>
            <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $tickets }} tiket</p>
        </div>
        <div class="stat-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Transaksi</p>
            <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $transactions->total() }}</p>
        </div>
    </div>

    <form action="{{ route('admin.keuangan.transaksi.index') }}" method="GET" class="mb-4 grid gap-2 rounded-2xl bg-white p-3 shadow-sm ring-1 ring-slate-100 sm:grid-cols-4">
        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari kode atau pembeli…" class="input sm:col-span-2">
        <input type="date" name="dari" value="{{ $filters['dari'] }}" class="input" title="Dari tanggal">
        <div class="flex gap-2">
            <input type="date" name="sampai" value="{{ $filters['sampai'] }}" class="input" title="Sampai tanggal">
            <button type="submit" class="btn-primary whitespace-nowrap">Filter</button>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pembeli</th>
                    <th>Jenis tiket</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Kunjungan</th>
                    <th>Metode</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td><a href="{{ route('admin.keuangan.transaksi.struk', $transaction) }}" class="font-mono text-xs font-bold text-brand-700 hover:underline">{{ $transaction->code }}</a></td>
                        <td class="text-sm font-semibold text-slate-800">{{ $transaction->buyer_name }}</td>
                        <td class="text-sm">{{ $transaction->ticketType->name }}</td>
                        <td class="text-sm">{{ $transaction->quantity }}</td>
                        <td class="whitespace-nowrap text-sm font-semibold"><x-money :amount="$transaction->total_price" /></td>
                        <td class="whitespace-nowrap text-xs text-slate-500">{{ $transaction->visit_date->format('d M Y') }}</td>
                        <td><x-badge color="slate">{{ $transaction->paymentLabel() }}</x-badge></td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.keuangan.transaksi.struk', $transaction) }}" class="btn-secondary btn-sm">Struk</a>
                                <a href="{{ route('admin.keuangan.transaksi.edit', $transaction) }}" class="btn-secondary btn-sm">Koreksi</a>
                                <form action="{{ route('admin.keuangan.transaksi.destroy', $transaction) }}" method="POST" onsubmit="return confirm('Hapus transaksi {{ $transaction->code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-8 text-center text-sm text-slate-500">Belum ada transaksi tiket.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $transactions->links() }}</div>
@endsection
