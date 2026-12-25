@extends('layouts.admin')

@section('title', 'Jadwal Shift')

@section('content')
    @php
        $current = \Illuminate\Support\Carbon::createFromFormat('Y-m', $month);
    @endphp

    <h1>Jadwal Shift</h1>

    <p>
        <a href="{{ route('admin.pekerjaan.jadwal.create') }}">+ Tambah jadwal</a>
        |
        <a href="{{ route('admin.pekerjaan.karyawan.index') }}">Data karyawan</a>
    </p>

    <p>
        <a href="{{ route('admin.pekerjaan.jadwal.index', ['bulan' => $current->copy()->subMonth()->format('Y-m'), 'karyawan' => $employeeFilter]) }}">&laquo; Bulan sebelumnya</a>
        |
        <strong>{{ $current->format('F Y') }}</strong>
        |
        <a href="{{ route('admin.pekerjaan.jadwal.index', ['bulan' => $current->copy()->addMonth()->format('Y-m'), 'karyawan' => $employeeFilter]) }}">Bulan berikutnya &raquo;</a>
    </p>

    <form action="{{ route('admin.pekerjaan.jadwal.index') }}" method="GET">
        <label for="bulan">Bulan</label>
        <input id="bulan" type="month" name="bulan" value="{{ $month }}">

        <label for="karyawan">Karyawan</label>
        <select id="karyawan" name="karyawan">
            <option value="">Semua karyawan</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected((string) $employeeFilter === (string) $employee->id)>
                    {{ $employee->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Tampilkan</button>
        <a href="{{ route('admin.pekerjaan.jadwal.index') }}">Reset</a>
    </form>

    

@if ($schedules->isEmpty())
    <p>Belum ada jadwal di bulan ini.</p>
@else
    <table class="schedule-table">
        <colgroup>
            <col style="width: 20%">
            <col style="width: 10%">
            <col style="width: 16%">
            <col style="width: 20%">
            <col style="width: 18%">
            <col style="width: 16%">
        </colgroup>

        <thead>
            <tr>
                <th>Karyawan</th>
                <th>Shift</th>
                <th>Jam</th>
                <th>Area</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        @foreach ($schedules as $date => $items)
            <tbody>
                <tr class="schedule-date-row">
                    <td colspan="6">
                        {{ \Illuminate\Support\Carbon::parse($date)->format('d M Y') }}
                    </td>
                </tr>

                @foreach ($items as $schedule)
                    <tr>
                        <td>{{ $schedule->user?->name ?? '-' }}</td>
                        <td>{{ $schedule->shiftLabel() }}</td>
                        <td>{{ $schedule->timeRange() }}</td>
                        <td>{{ $schedule->area ?: '-' }}</td>
                        <td>{{ $schedule->notes ?: '-' }}</td>
                        <td>
                            <a href="{{ route('admin.pekerjaan.jadwal.edit', $schedule) }}">Ubah</a>

                            <form action="{{ route('admin.pekerjaan.jadwal.destroy', $schedule) }}"
                                  method="POST"
                                  style="display:inline"
                                  onsubmit="return confirm('Hapus jadwal {{ $schedule->user?->name }} tanggal {{ $schedule->date->format('d M Y') }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        @endforeach
    </table>
@endif
@endsection