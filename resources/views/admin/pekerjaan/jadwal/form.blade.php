@extends('layouts.admin')

@section('title', $schedule->exists ? 'Ubah Jadwal' : 'Tambah Jadwal')

@section('content')
    <h1>{{ $schedule->exists ? 'Ubah Jadwal' : 'Tambah Jadwal' }}</h1>

    <p><a href="{{ route('admin.pekerjaan.jadwal.index') }}">&laquo; Kembali ke jadwal</a></p>

    <form action="{{ $schedule->exists
            ? route('admin.pekerjaan.jadwal.update', $schedule)
            : route('admin.pekerjaan.jadwal.store') }}"
          method="POST">
        @csrf
        @if ($schedule->exists)
            @method('PUT')
        @endif

        <p>
            <label for="user_id">Karyawan</label><br>
            <select id="user_id" name="user_id" required>
                <option value="">-- pilih karyawan --</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected((string) old('user_id', $schedule->user_id) === (string) $employee->id)>
                        {{ $employee->name }} ({{ $employee->roleLabel() }})
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="date">Tanggal</label><br>
            <input id="date" type="date" name="date" required
                   value="{{ old('date', $schedule->date ? $schedule->date->format('Y-m-d') : '') }}">
        </p>

        <p>
            <label for="shift">Shift</label><br>
            <select id="shift" name="shift" required>
                @foreach ($shifts as $shift)
                    <option value="{{ $shift }}" @selected(old('shift', $schedule->shift) === $shift)>
                        {{ ucfirst($shift) }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="start_time">Jam mulai</label><br>
            <input id="start_time" type="time" name="start_time" required
                   value="{{ old('start_time', substr((string) $schedule->start_time, 0, 5)) }}">
        </p>

        <p>
            <label for="end_time">Jam selesai</label><br>
            <input id="end_time" type="time" name="end_time" required
                   value="{{ old('end_time', substr((string) $schedule->end_time, 0, 5)) }}">
            <br><small>Harus setelah jam mulai.</small>
        </p>

        <p>
            <label for="area">Area tugas</label><br>
            <input id="area" type="text" name="area" value="{{ old('area', $schedule->area) }}"
                   placeholder="contoh: Resepsionis &amp; Tiket">
        </p>

        <p>
            <label for="notes">Catatan</label><br>
            <input id="notes" type="text" name="notes" value="{{ old('notes', $schedule->notes) }}">
        </p>

        <button type="submit">{{ $schedule->exists ? 'Simpan Perubahan' : 'Tambah Jadwal' }}</button>
    </form>
@endsection