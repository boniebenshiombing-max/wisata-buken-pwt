
@extends('layouts.worker')

@section('title', 'Jadwal Saya')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/detail-jadwal.css') }}">
@endpush

@section('content')
<div class="schedule-page">

    <div class="schedule-heading">
        <div>
            <h1>Jadwal Kerja</h1>
            <p>Berikut daftar jadwal kerja kamu.</p>
        </div>

        <div class="month-navigation">
            <a href="{{ route('pekerja.jadwal.index', ['bulan' => $month->copy()->subMonth()->format('Y-m')]) }}">
                &laquo;
            </a>

            <strong>{{ $month->format('F Y') }}</strong>

            <a href="{{ route('pekerja.jadwal.index', ['bulan' => $month->copy()->addMonth()->format('Y-m')]) }}">
                &raquo;
            </a>
        </div>
    </div>

    <div class="schedule-summary">
        <div class="summary-card">
            <span>Total Shift</span>
            <strong>{{ $total }}</strong>
            <small>Jadwal bulan ini</small>
        </div>

        <div class="summary-card">
            <span>Shift Hari Ini</span>
            <strong>{{ $todayCount }}</strong>
            <small>Jadwal hari ini</small>
        </div>
    </div>

    <div class="schedule-information">
        <strong>Informasi Jadwal</strong>
        <p>
            Periksa jadwal kerja secara berkala dan pastikan kamu hadir
            sesuai waktu serta lokasi tugas yang telah ditentukan.
        </p>
    </div>

    <div class="schedule-list">
        <h2>Jadwal Saya</h2>

        @if ($schedules->isEmpty())
            <p class="empty-schedule">Belum ada jadwal di bulan ini.</p>
        @else
            @foreach ($schedules as $date => $items)
                <div class="schedule-date-group">
                    <h3>
                        {{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                    </h3>

                    <div class="schedule-table-wrapper">
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Shift</th>
                                    <th>Lokasi Tugas</th>
                                    <th>Catatan</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($items as $schedule)
                                    <tr>
                                        <td>{{ $schedule->timeRange() }}</td>
                                        <td>{{ $schedule->shiftLabel() }}</td>
                                        <td>{{ $schedule->area ?: '-' }}</td>
                                        <td>{{ $schedule->notes ?: '-' }}</td>
                                        <td>
                                            <span class="schedule-status">
                                                Terjadwal
                                            </span>
                                        </td>
                                        <td>
                                            <button
                                                type="button"
                                                class="detail-button"
                                                data-shift="{{ $schedule->shiftLabel() }}"
                                                data-time="{{ $schedule->timeRange() }}"
                                                data-area="{{ $schedule->area ?: '-' }}"
                                                data-notes="{{ $schedule->notes ?: '-' }}"
                                                data-date="{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, d F Y') }}"
                                            >
                                                Detail
                                                <span>&rsaquo;</span>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

{{-- Modal Detail Jadwal --}}
<div class="detail-modal-overlay" id="detailModal">
    <div class="detail-modal">

        <div class="modal-header">
            <h2>Detail Jadwal</h2>

            <button type="button" class="modal-close" id="closeModal">
                &times;
            </button>
        </div>

        <div class="modal-content">
            <div class="modal-task-heading">
                <div class="task-name">
                    <span class="task-icon">▦</span>
                    <strong id="modalShift">Nama Shift</strong>
                </div>

                <span class="schedule-status">Terjadwal</span>
            </div>

            <div class="modal-detail-list">
                <div class="modal-detail-item">
                    <span class="detail-icon">▣</span>
                    <span id="modalDate">Tanggal jadwal</span>
                </div>

                <div class="modal-detail-item">
                    <span class="detail-icon">◷</span>
                    <span id="modalTime">Waktu jadwal</span>
                </div>

                <div class="modal-detail-item">
                    <span class="detail-icon">⌖</span>
                    <span id="modalArea">Lokasi tugas</span>
                </div>

                <div class="modal-detail-item">
                    <span class="detail-icon">♧</span>
                    <span id="modalNotes">Catatan jadwal</span>
                </div>
            </div>

            <div class="modal-team">
                <h3>Informasi Jadwal</h3>
                <p>
                    Pastikan kamu hadir sesuai waktu dan lokasi tugas
                    yang telah ditentukan.
                </p>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="modal-close-button" id="closeModalButton">
                ✓ Tutup
            </button>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('detailModal');

    const closeButtons = [
        document.getElementById('closeModal'),
        document.getElementById('closeModalButton')
    ];

    document.querySelectorAll('.detail-button').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('modalShift').textContent = this.dataset.shift;
            document.getElementById('modalDate').textContent = this.dataset.date;
            document.getElementById('modalTime').textContent = this.dataset.time;
            document.getElementById('modalArea').textContent = this.dataset.area;
            document.getElementById('modalNotes').textContent = this.dataset.notes;

            modal.classList.add('show');
        });
    });

    function closeModal() {
        modal.classList.remove('show');
    }

    closeButtons.forEach(function (button) {
        button.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });
});
</script>
@endpush
