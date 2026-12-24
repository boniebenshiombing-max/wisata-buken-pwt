@extends('layouts.admin')

@section('title', 'Detail Karyawan')

@section('content')
    <h1>Detail Karyawan</h1>

    <p><a href="{{ route('admin.pekerjaan.karyawan.index') }}">&laquo; Kembali ke daftar</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tbody>
            <tr>
                <th>Nama</th>
                <td>{{ $employee->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $employee->email }}</td>
            </tr>
            <tr>
                <th>No. HP</th>
                <td>{{ $employee->phone ?: '-' }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $employee->address ?: '-' }}</td>
            </tr>
            <tr>
                <th>Role</th>
                <td>{{ $employee->roleLabel() }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            </tr>
            <tr>
                <th>Total shift</th>
                <td>{{ $employee->schedules_count }}</td>
            </tr>
            <tr>
                <th>Terdaftar</th>
                <td>{{ $employee->created_at?->format('d M Y H:i') }}</td>
            </tr>
        </tbody>
    </table>

    <p>
        <div class="employee-detail-actions">
    <a href="{{ route('admin.pekerjaan.karyawan.edit', $employee) }}"
       class="btn-edit-employee">
        <span>✎</span> Ubah Data Karyawan
    </a>

    <a href="{{ route('admin.pekerjaan.jadwal.create', ['karyawan' => $employee->id]) }}"
       class="btn-add-schedule">
        <span>＋</span> Tambah Jadwal
    </a>
    </div>
    </p>

    <h2>14 jadwal terakhir</h2>
    @if ($schedules->isEmpty())
        <p>Belum ada jadwal untuk karyawan ini.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Shift</th>
                    <th>Jam</th>
                    <th>Area</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedules as $schedule)
                    <tr>
                        <td>{{ $schedule->date->format('d M Y') }}</td>
                        <td>{{ $schedule->shiftLabel() }}</td>
                        <td>{{ $schedule->timeRange() }}</td>
                        <td>{{ $schedule->area ?: '-' }}</td>
                        <td>{{ $schedule->notes ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection