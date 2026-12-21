@extends('layouts.admin')

@section('title', 'Struk Tiket')
@section('heading', 'Struk transaksi')
@section('subheading', 'Kode '.$transaction->code)

@section('actions')
    <button type="button" onclick="window.print()" class="btn-primary btn-sm">Cetak struk</button>
    <a href="{{ route('admin.keuangan.transaksi.index') }}" class="btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
            <div class="text-center">
                <p class="text-lg font-extrabold tracking-tight text-slate-900">Wisata Buken</p>
                <p class="text-xs text-slate-500">Desa Buken, Sumbang, Banyumas</p>
                <p class="mt-1 font-mono text-[11px] text-slate-400">{{ $transaction->code }}</p>
            </div>

            <div class="my-4 border-t border-dashed border-slate-200"></div>

            <div class="space-y-1.5 text-xs">
                <div class="flex justify-between gap-2"><span class="text-slate-500">Tanggal</span><span class="font-semibold">{{ $transaction->created_at->format('d/m/Y H:i') }}</span></div>
                <div class="flex justify-between gap-2"><span class="text-slate-500">Kasir</span><span class="font-semibold">{{ $transaction->cashier->name }}</span></div>
                <div class="flex justify-between gap-2"><span class="text-slate-500">Pembeli</span><span class="font-semibold">{{ $transaction->buyer_name }}</span></div>
                <div class="flex justify-between gap-2"><span class="text-slate-500">Kunjungan</span><span class="font-semibold">{{ $transaction->visit_date->format('d/m/Y') }}</span></div>
            </div>

            <div class="my-4 border-t border-dashed border-slate-200"></div>

            <div class="space-y-1.5 text-xs">
                <div class="flex justify-between gap-2">
                    <span>{{ $transaction->ticketType->name }} × {{ $transaction->quantity }}</span>
                    <span class="font-semibold"><x-money :amount="$transaction->unit_price * $transaction->quantity" /></span>
                </div>
                <div class="flex justify-between gap-2 text-slate-500">
                    <span>Harga satuan</span>
                    <span><x-money :amount="$transaction->unit_price" /></span>
                </div>
            </div>

            <div class="my-4 border-t border-dashed border-slate-200"></div>

            <div class="flex items-baseline justify-between">
                <span class="text-sm font-bold text-slate-900">TOTAL</span>
                <span class="text-xl font-extrabold text-brand-700"><x-money :amount="$transaction->total_price" /></span>
            </div>
            <p class="mt-1 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $transaction->paymentLabel() }}</p>

            <div class="mt-5 rounded-xl bg-sand-50 p-3 text-center text-[11px] text-sand-900 ring-1 ring-sand-200">
                Terima kasih telah berkunjung. Simpan struk ini selama berada di area wisata.
            </div>
        </div>

        <div class="mt-4 flex justify-center gap-2">
            <a href="{{ route('admin.keuangan.transaksi.edit', $transaction) }}" class="btn-secondary btn-sm">Koreksi transaksi</a>
            <form action="{{ route('admin.keuangan.transaksi.destroy', $transaction) }}" method="POST" onsubmit="return confirm('Hapus transaksi {{ $transaction->code }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger btn-sm">Hapus</button>
            </form>
        </div>
    </div>
@endsection
