
@extends('layouts.worker')

@section('title', 'Dashboard')

@section('content')
<div class="worker-dashboard">

    {{-- Header --}}
    <div class="dashboard-header">
        <div>
            <span class="breadcrumb">Ruang Pekerja / Dashboard</span>
            @php
    $hour = now()->hour;

    if ($hour >= 4 && $hour < 11) {
        $greeting = 'Selamat pagi';
    } elseif ($hour >= 11 && $hour < 15) {
        $greeting = 'Selamat siang';
    } elseif ($hour >= 15 && $hour < 18) {
        $greeting = 'Selamat sore';
    } else {
        $greeting = 'Selamat malam';
    }
@endphp

<h1>{{ $greeting }}, {{ auth()->user()->name }}!</h1>
            <p>Selamat datang di halaman jadwal kerja. Semoga harimu menyenangkan.</p>
        </div>

        <div class="header-date">
            <span>{{ now()->format('d M Y') }}</span>
            <strong>{{ now()->format('H:i') }}</strong>
        </div>
    </div>

    {{-- Informasi --}}
    <div class="schedule-notice">
        <div class="notice-icon">i</div>
        <div>
            <strong>Informasi Jadwal</strong>
            <p>Jadwal kerja dapat berubah sewaktu-waktu. Pastikan untuk selalu mengecek informasi terbaru.</p>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="section-heading">
        <div>
            <h2>Ringkasan Jadwal</h2>
            <p>Informasi jadwal kerja kamu.</p>
        </div>
    </div>

    
<div class="summary-grid">

    {{-- Total Shift --}}
    <div class="summary-card">
        <div class="summary-icon green">◷</div>
        <div class="summary-info">
            <span>Total Shift</span>
            <small>{{ $today->count() }} Kegiatan</small>
        </div>
    </div>

    {{-- Lokasi Tugas --}}
    <div class="summary-card">
        <div class="summary-icon blue">◎</div>
        <div class="summary-info">
            <span>Lokasi Tugas</span>
            <small>
                {{ $today->pluck('area')->filter()->unique()->implode(' & ') ?: '-' }}
            </small>
        </div>
    </div>

    {{-- Rekan Kerja --}}
    <div class="summary-card">
        <div class="summary-icon orange">♧</div>
        <div class="summary-info">
            <span>Rekan Kerja</span>
            <small>{{ $coworkerCount ?? '-' }} Orang</small>
        </div>
    </div>

</div>


  
{{-- Jadwal Hari Ini --}}
<div class="section-heading today-heading">
    <div>
        <h2>Jadwal Hari Ini</h2>
        <p>Berikut kegiatan yang perlu kamu lakukan hari ini.</p>
    </div>

    <span class="date-label">{{ now()->format('d M Y') }}</span>
</div>

<div class="schedule-card">
    @if ($today->isEmpty())
        <div class="empty-schedule">
            <div class="empty-icon">▦</div>
            <strong>Belum Ada Jadwal</strong>
            <p>Tidak ada shift kerja yang dijadwalkan untuk hari ini.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Shift</th>
                        <th>Waktu</th>
                        <th>Lokasi Tugas</th>
                        <th>Catatan</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($today as $schedule)
                        <tr>
                            <td><strong>{{ $schedule->shiftLabel() }}</strong></td>
                            <td>{{ $schedule->timeRange() }}</td>
                            <td>{{ $schedule->area ?: '-' }}</td>
                            <td>{{ $schedule->notes ?: '-' }}</td>
                            <td>
                                <a href="#detail-jadwal-{{ $schedule->id }}"
                                   class="detail-schedule-button">
                                    Detail Jadwal <span>→</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Modal Detail Setiap Jadwal --}}
@foreach ($today as $schedule)
    <div class="detail-modal-overlay"
         id="detail-jadwal-{{ $schedule->id }}">

        <div class="detail-modal">

            <div class="detail-modal-header">
                <h2>Detail Jadwal</h2>

                <a href="#" class="detail-modal-x" aria-label="Tutup">
                    &times;
                </a>
            </div>

            <div class="detail-modal-body">

                <div class="detail-modal-task">
                    <div>
                        <span class="detail-modal-icon">▦</span>
                        <strong>{{ $schedule->shiftLabel() }}</strong>
                    </div>

                    <span class="detail-modal-status">Terjadwal</span>
                </div>

                <div class="detail-modal-information">
                    <div class="detail-information-row">
                        <span>▣</span>
                        <p>{{ now()->translatedFormat('l, d F Y') }}</p>
                    </div>

                    <div class="detail-information-row">
                        <span>◷</span>
                        <p>{{ $schedule->timeRange() }}</p>
                    </div>

                    <div class="detail-information-row">
                        <span>⌖</span>
                        <p>{{ $schedule->area ?: '-' }}</p>
                    </div>

                    <div class="detail-information-row">
                        <span>♧</span>
                        <p>{{ $schedule->notes ?: 'Tidak ada catatan.' }}</p>
                    </div>
                </div>

                <div class="detail-modal-team">
                    <h3>Informasi Tugas</h3>
                    <p>
                        Pastikan kamu melaksanakan tugas sesuai jadwal,
                        waktu, dan lokasi yang telah ditentukan.
                    </p>
                </div>

            </div>

            <div class="detail-modal-footer">
                <a href="#">✓ Tutup</a>
            </div>

        </div>
    </div>
@endforeach

    {{-- Jadwal Mendatang --}}
    <div class="section-heading upcoming-heading">
        <div>
            <h2>Jadwal 7 Hari ke Depan</h2>
            <p>Lihat jadwal kerja yang sudah dibuat oleh admin.</p>
        </div>

        <a href="{{ route('pekerja.jadwal.semua') }}" class="btn-all-schedule">
    Lihat Semua Jadwal
    <span>→</span>
</a>
    </div>

    <div class="schedule-card">
        @if ($upcoming->isEmpty())
            <div class="empty-schedule">
                <div class="empty-icon">▦</div>
                <strong>Belum Ada Jadwal Mendatang</strong>
                <p>Jadwal untuk tujuh hari ke depan belum tersedia.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Waktu</th>
                            <th>Lokasi Tugas</th>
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
            </div>
        @endif
    </div>

</div>
@endsection

