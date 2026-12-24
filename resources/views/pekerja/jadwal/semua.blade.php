
@extends('layouts.worker')

@section('title', 'Semua Jadwal Pekerja')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/jadwal.semua.css') }}">
@endpush

@section('content')
<div class="all-schedule-page">

    {{-- Header --}}
    <div class="schedule-heading">
        <div>
            <span class="schedule-breadcrumb">
                Ruang Pekerja / Jadwal Kerja
            </span>

            <h1>Semua Jadwal Pekerja</h1>
            <p>Lihat jadwal kerja rekan-rekan di Wisata Buken.</p>
        </div>
    </div>

    {{-- Pencarian dan Navigasi Minggu --}}
    <div class="schedule-toolbar">

       <form action="{{ route('pekerja.jadwal.semua') }}" method="GET" class="schedule-search">
            <span class="search-icon">⌕</span>

            <input
                type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nama pekerja..."
            >

            <input
                type="hidden"
                name="minggu"
                value="{{ $awalMinggu->toDateString() }}"
            >

            <button type="submit">Cari</button>
        </form>

        <div class="week-navigation">
            <a href="{{ route('pekerja.jadwal.semua', [
                'minggu' => $awalMinggu->copy()->subWeek()->toDateString(),
                'cari' => request('cari')
            ]) }}" class="week-arrow">‹</a>

            <div class="week-label">
                <strong>
                    {{ $awalMinggu->translatedFormat('d M') }}
                    – {{ $akhirMinggu->translatedFormat('d M Y') }}
                </strong>
                <span>Periode jadwal</span>
            </div>

            <a href="{{ route('pekerja.jadwal.semua', [
                'minggu' => $awalMinggu->copy()->addWeek()->toDateString(),
                'cari' => request('cari')
            ]) }}" class="week-arrow">›</a>
        </div>

    </div>

    {{-- Informasi --}}
    <div class="schedule-info">
        <div>
            <span class="info-dot"></span>
            Jadwal kerja rekan
        </div>

        <span>{{ $pekerja->count() }} pekerja ditemukan</span>
    </div>

    {{-- Tabel Jadwal --}}
    <div class="schedule-table-wrapper">
        <table class="all-schedule-table">

            <thead>
                <tr>
                    <th class="worker-column">Nama Pekerja</th>

                    @foreach ($tanggalMinggu as $tanggal)
                        <th>
                            <span class="day-name">
                                {{ $tanggal->translatedFormat('D') }}
                            </span>

                            <span class="day-date">
                                {{ $tanggal->format('d/m') }}
                            </span>
                        </th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @forelse ($pekerja as $orang)
                    <tr>
                        <td class="worker-name">
                            <div class="worker-avatar">
                                {{ strtoupper(substr($orang->name, 0, 1)) }}
                            </div>

                            <span>{{ $orang->name }}</span>
                        </td>

                        @foreach ($tanggalMinggu as $tanggal)
                            @php
                                $jadwalHari = $orang->schedules->filter(
                                    fn ($jadwal) => $jadwal->date->toDateString()
                                        === $tanggal->toDateString()
                                );
                            @endphp

                            <td class="schedule-cell">
                                @forelse ($jadwalHari as $jadwal)
                                    <div class="schedule-item">
                                        <span class="schedule-shift">
                                            {{ $jadwal->shiftLabel() }}
                                        </span>

                                        <span class="schedule-area">
                                            {{ $jadwal->area }}
                                        </span>

                                        <span class="schedule-time">
                                            {{ $jadwal->timeRange() }}
                                        </span>
                                    </div>
                                @empty
                                    <span class="no-schedule">
                                        Belum ada jadwal
                                    </span>
                                @endforelse
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-schedule">
                            @if (request('cari'))
                                Pekerja dengan nama tersebut tidak ditemukan.
                            @else
                                Belum ada data pekerja yang dapat ditampilkan.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="schedule-footer">
        Jadwal ditampilkan berdasarkan periode satu minggu.
    </div>

</div>
@endsection
