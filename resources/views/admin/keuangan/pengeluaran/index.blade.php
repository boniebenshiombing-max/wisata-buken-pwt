@extends('layouts.admin')

@section('title', 'Pengeluaran')
@section('heading', 'Pengeluaran operasional')
@section('subheading', 'Catat biaya operasional. Data otomatis dikirim ke laporan dan file Excel.')

@section('actions')
    <a href="{{ route('admin.keuangan.pengeluaran.create') }}" class="btn-primary btn-sm">+ Catat pengeluaran</a>
@endsection

@section('content')
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <form action="{{ route('admin.keuangan.pengeluaran.index') }}" method="GET" class="flex items-end gap-2">
            <div>
                <label for="bulan" class="label">Bulan</label>
                <input id="bulan" type="month" name="bulan" value="{{ $month }}" class="input">
            </div>
            <button type="submit" class="btn-primary">Tampilkan</button>
        </form>
        <div class="rounded-xl bg-rose-50 px-4 py-2.5 text-sm ring-1 ring-rose-200">
            <span class="text-rose-700">Total pengeluaran:</span>
            <span class="font-extrabold text-rose-800"><x-money :amount="$total" /></span>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($expenses as $expense)
                    <tr>
                        <td class="whitespace-nowrap text-xs text-slate-500">{{ $expense->date->format('d M Y') }}</td>
                        <td><x-badge color="rose">{{ $expense->category }}</x-badge></td>
                        <td class="text-sm">{{ $expense->description }}</td>
                        <td class="text-xs">{{ $expense->payment_method === 'qris' ? 'QRIS' : ucfirst($expense->payment_method) }}</td>
                        <td class="whitespace-nowrap text-sm font-semibold text-rose-700"><x-money :amount="$expense->amount" /></td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.keuangan.pengeluaran.edit', $expense) }}" class="btn-secondary btn-sm">Ubah</a>
                                <form action="{{ route('admin.keuangan.pengeluaran.destroy', $expense) }}" method="POST" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-sm text-slate-500">Belum ada pengeluaran pada bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $expenses->links() }}</div>
@endsection
