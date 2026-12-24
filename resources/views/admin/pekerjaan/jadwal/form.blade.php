@extends('layouts.admin')

@section('title', $schedule->exists ? 'Ubah Jadwal' : 'Tambah Jadwal')

@section('content')
    <h1>{{ $schedule->exists ? 'Ubah Jadwal' : 'Tambah Jadwal' }}</h1>

    <p><a href="{{ route('admin.pekerjaan.jadwal.index') }}">&laquo; Kembali ke jadwal</a></p>

    
<form action="{{ $schedule->exists
        ? route('admin.pekerjaan.jadwal.update', $schedule)
        : route('admin.pekerjaan.jadwal.store') }}"
      method="POST" class="schedule-form-card">

    @csrf
    @if ($schedule->exists)
        @method('PUT')
    @endif

    <div class="schedule-form-grid">
        <div class="schedule-field">
            <label for="user_id">Karyawan</label>
            <select id="user_id" name="user_id" required>
                <option value="">-- Pilih karyawan --</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}"
                        @selected((string) old('user_id', $schedule->user_id) === (string) $employee->id)>
                        {{ $employee->name }} ({{ $employee->roleLabel() }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="schedule-field">
            <label for="date">Tanggal</label>
            <input id="date" type="date" name="date" required
                value="{{ old('date', $schedule->date ? $schedule->date->format('Y-m-d') : '') }}">
        </div>

        <div class="schedule-field">
            <label for="shift">Shift</label>
            <select id="shift" name="shift" required>
                @foreach ($shifts as $shift)
                    <option value="{{ $shift }}"
                        @selected(old('shift', $schedule->shift) === $shift)>
                        {{ ucfirst($shift) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="schedule-field">
            <label for="area">Area Tugas</label>
            <input id="area" type="text" name="area"
                value="{{ old('area', $schedule->area) }}"
                placeholder="Contoh: Resepsionis &amp; Tiket">
        </div>

        <div class="schedule-field">
            <label for="start_time">Jam Mulai</label>
            <input id="start_time" type="time" name="start_time" required
                value="{{ old('start_time', substr((string) $schedule->start_time, 0, 5)) }}">
        </div>

        <div class="schedule-field">
            <label for="end_time">Jam Selesai</label>
            <input id="end_time" type="time" name="end_time" required
                value="{{ old('end_time', substr((string) $schedule->end_time, 0, 5)) }}">
            <small>Harus setelah jam mulai.</small>
        </div>

        <div class="schedule-field schedule-notes">
            <label for="notes">Catatan</label>
            <textarea id="notes" name="notes" rows="3"
                placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes', $schedule->notes) }}</textarea>
        </div>
    </div>

    <div class="schedule-form-footer">
        <button type="submit">
            {{ $schedule->exists ? 'Simpan Perubahan' : '+ Tambah Jadwal' }}
        </button>
    </div>
</form>
@endsection