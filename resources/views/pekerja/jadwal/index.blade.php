@extends('layouts.worker')

@section('title', 'Jadwal Saya')

@section('content')
    <h1>Jadwal Saya — {{ $month->translatedFormat('F Y') }}</h1>

    <p>
        Total shift bulan ini: <strong>{{ $total }}</strong> |
        Shift hari ini: <strong>{{ $todayCount }}</strong>
    </p>

    @if ($schedules->isEmpty())
        <p>Belum ada jadwal untuk bulan ini.</p>
    @else
        @foreach ($schedules as $date => $items)
            <h2>{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, d F Y') }}</h2>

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
                    @foreach ($items as $schedule)
                        <tr>
                            <td>{{ $schedule->shiftLabel() }}</td>
                            <td>{{ $schedule->timeRange() }}</td>
                            <td>{{ $schedule->area ?: '-' }}</td>
                            <td>{{ $schedule->notes ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif

    <p><a href="{{ route('pekerja.dashboard') }}">&laquo; Kembali ke dashboard</a></p>
@endsection
