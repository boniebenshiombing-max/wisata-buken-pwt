@extends('layouts.admin')

@section('title', $expense->exists ? 'Ubah Pengeluaran' : 'Catat Pengeluaran')

@section('heading', $expense->exists ? 'Ubah pengeluaran' : 'Catat pengeluaran')
@section('subheading', 'Biaya operasional akan tercatat di laporan keuangan dan file Excel.')

@section('actions')
    <a href="{{ route('admin.keuangan.pengeluaran.index') }}" class="btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')
    <form action="{{ $expense->exists ? route('admin.keuangan.pengeluaran.update', $expense) : route('admin.keuangan.pengeluaran.store') }}" method="POST" class="mx-auto max-w-2xl">
        @csrf
        @if ($expense->exists)
            @method('PUT')
        @endif

        <div class="card space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="date" class="label">Tanggal</label>
                    <input id="date" type="date" name="date" value="{{ old('date', optional($expense->date)->format('Y-m-d') ?? now()->toDateString()) }}" required class="input">
                    @error('date')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="category" class="label">Kategori</label>
                    <input id="category" type="text" name="category" value="{{ old('category', $expense->category) }}" required class="input" placeholder="Contoh: Listrik & Air" list="kategori-list">
                    <datalist id="kategori-list">
                        <option value="Perawatan Kolam"></option>
                        <option value="Listrik & Air"></option>
                        <option value="Kebersihan"></option>
                        <option value="Gaji Pekerja"></option>
                        <option value="Perbaikan Fasilitas"></option>
                        <option value="Operasional Lain"></option>
                    </datalist>
                    @error('category')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="description" class="label">Keterangan</label>
                <textarea id="description" name="description" rows="3" required class="input" placeholder="Rincian singkat pengeluaran">{{ old('description', $expense->description) }}</textarea>
                @error('description')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="amount" class="label">Nominal (Rp)</label>
                    <input id="amount" type="number" name="amount" min="1" value="{{ old('amount', $expense->amount) }}" required class="input" placeholder="150000">
                    @error('amount')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="payment_method" class="label">Metode</label>
                    <select id="payment_method" name="payment_method" class="input" required>
                        <option value="tunai" @selected(old('payment_method', $expense->payment_method) === 'tunai')>Tunai</option>
                        <option value="qris" @selected(old('payment_method', $expense->payment_method) === 'qris')>QRIS</option>
                        <option value="transfer" @selected(old('payment_method', $expense->payment_method) === 'transfer')>Transfer</option>
                    </select>
                    @error('payment_method')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <button type="submit" class="btn-primary w-full">{{ $expense->exists ? 'Simpan perubahan' : 'Simpan pengeluaran' }}</button>
        </div>
    </form>
@endsection
