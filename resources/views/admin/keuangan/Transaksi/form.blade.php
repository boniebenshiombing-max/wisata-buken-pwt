@extends('layouts.admin')

@section('title', $transaction->exists ? 'Koreksi Transaksi' : 'Jual Tiket')

@section('heading', $transaction->exists ? 'Koreksi transaksi tiket' : 'Jual tiket di kasir')
@section('subheading', $transaction->exists ? 'Kode '.$transaction->code : 'Catat pembelian tiket tunai atau QRIS. Data langsung masuk ke Excel keuangan.')

@section('actions')
    <a href="{{ route('admin.keuangan.transaksi.index') }}" class="btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')
    <form action="{{ $transaction->exists ? route('admin.keuangan.transaksi.update', $transaction) : route('admin.keuangan.transaksi.store') }}" method="POST" class="grid gap-6 lg:grid-cols-3">
        @csrf
        @if ($transaction->exists)
            @method('PUT')
        @endif

        <div class="card space-y-4 lg:col-span-2">
            <h2 class="text-base font-bold text-slate-900">Detail pembelian</h2>

            <div>
                <label for="buyer_name" class="label">Nama pembeli</label>
                <input id="buyer_name" type="text" name="buyer_name" value="{{ old('buyer_name', $transaction->buyer_name) }}" required class="input" placeholder="Nama pembeli / komunitas">
                @error('buyer_name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="ticket_type_id" class="label">Jenis tiket</label>
                    <select id="ticket_type_id" name="ticket_type_id" class="input" required>
                        <option value="">Pilih tiket…</option>
                        @foreach ($ticketTypes as $type)
                            @php
                                $priceLabel = method_exists($type, 'priceLabel')
                                    ? $type->priceLabel()
                                    : 'Rp '.number_format((int) $type->price, 0, ',', '.');
                            @endphp
                            <option value="{{ $type->id }}" data-price="{{ $type->price }}" @selected((int) old('ticket_type_id', $transaction->ticket_type_id) === (int) $type->id)>
                                {{ $type->name }} — {{ $priceLabel }}
                            </option>
                        @endforeach
                    </select>
                    @error('ticket_type_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="quantity" class="label">Jumlah tiket</label>
                    <input id="quantity" type="number" name="quantity" min="1" max="100" value="{{ old('quantity', $transaction->quantity ?? 1) }}" required class="input">
                    @error('quantity')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="visit_date" class="label">Tanggal kunjungan</label>
                    <input id="visit_date" type="date" name="visit_date" value="{{ old('visit_date', optional($transaction->visit_date)->format('Y-m-d') ?? now()->toDateString()) }}" required class="input">
                    @error('visit_date')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="payment_method" class="label">Metode pembayaran</label>
                    <select id="payment_method" name="payment_method" class="input" required>
                        <option value="tunai" @selected(old('payment_method', $transaction->payment_method) === 'tunai')>Tunai</option>
                        <option value="qris" @selected(old('payment_method', $transaction->payment_method) === 'qris')>QRIS</option>
                    </select>
                    @error('payment_method')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="card">
                <h2 class="text-sm font-bold text-slate-900">Ringkasan</h2>
                <div class="mt-3 rounded-xl bg-brand-50 p-4 ring-1 ring-brand-100">
                    <p class="text-xs text-brand-700">Total bayar</p>
                    <p id="total-preview" class="mt-1 text-2xl font-extrabold text-brand-800">Rp 0</p>
                </div>
                <p class="mt-3 text-xs text-slate-500">Total dihitung otomatis dari harga jenis tiket × jumlah.</p>
            </div>

            <div class="card">
                <p class="text-xs text-slate-500">Dicatat oleh</p>
                <p class="mt-1 text-sm font-bold text-slate-800">{{ optional(auth()->user())->name ?? 'Kasir' }}</p>
                <p class="text-xs text-slate-500">Kasir · {{ now()->translatedFormat('d F Y') }}</p>
            </div>

            <button type="submit" class="btn-primary w-full">{{ $transaction->exists ? 'Simpan koreksi' : 'Simpan & cetak struk' }}</button>
        </div>
    </form>

    <script>
        (() => {
            const type = document.getElementById('ticket_type_id');
            const qty = document.getElementById('quantity');
            const preview = document.getElementById('total-preview');

            const update = () => {
                const price = Number(type.selectedOptions[0]?.dataset.price ?? 0);
                const count = Number(qty.value || 0);
                preview.textContent = 'Rp ' + (price * count).toLocaleString('id-ID');
            };

            type.addEventListener('change', update);
            qty.addEventListener('input', update);
            update();
        })();
    </script>
@endsection