@extends('layouts.worker')

@section('title', 'Dashboard')

@section('content')
    <h1>Halo, {{ auth()->user()->name }}!</h1>
    <p>Ringkasan jadwal shift kamu.</p>

    <ul>
        <li>Shift hari ini: <strong>{{ $today->count() }}</strong></li>
        <li>Shift 7 hari ke depan: <strong>{{ $upcoming->count() }}</strong></li>
        <li>Total shift bulan ini: <strong>{{ $totalThisMonth }}</strong></li>
    </ul>

    <h2>Jadwal hari ini</h2>
    @if ($today->isEmpty())
        <p>Tidak ada shift hari ini.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Shift</th>
                    <th>Jam</th>
                    <th>Area</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($today as $schedule)
                    <tr>
                        <td>{{ $schedule->shiftLabel() }}</td>
                        <td>{{ $schedule->timeRange() }}</td>
                        <td>{{ $schedule->area ?: '-' }}</td>
                        <td>{{ $schedule->notes ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>7 hari ke depan</h2>
    @if ($upcoming->isEmpty())
        <p>Belum ada jadwal untuk minggu ini.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Shift</th>
                    <th>Jam</th>
                    <th>Area</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($upcoming as $schedule)
                    <tr>
                        <td>{{ $schedule->date->format('d M Y') }}</td>
                        <td>{{ $schedule->shiftLabel() }}</td>
                        <td>{{ $schedule->timeRange() }}</td>
                        <td>{{ $schedule->area ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p><a href="{{ route('pekerja.jadwal.index') }}">Lihat semua jadwal saya</a></p>
@endsection