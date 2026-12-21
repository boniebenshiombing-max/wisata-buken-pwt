<?php

namespace App\Http\Controllers\Pekerja\Worker;

use App\Http\Controllers\Controller;
use App\Models\WorkSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    // Jadwal pribadi pekerja
    public function index(Request $request): View
    {
        try {
            $month = Carbon::createFromFormat(
                'Y-m',
                (string) $request->query('bulan', now()->format('Y-m'))
            )->startOfMonth();
        } catch (\Throwable) {
            $month = now()->startOfMonth();
        }

        $schedules = WorkSchedule::query()
            ->where('user_id', $request->user()->id)
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('pekerja.jadwal.index', [
            'schedules' => $schedules->groupBy(
                fn (WorkSchedule $schedule) => $schedule->date->toDateString()
            ),
            'month' => $month,
            'total' => $schedules->count(),
            'todayCount' => $schedules->filter(
                fn (WorkSchedule $schedule) => $schedule->date->isToday()
            )->count(),
        ]);
    }

    // Melihat jadwal rekan kerja selama satu minggu
    public function all(Request $request): View
    {
        try {
            $awalMinggu = Carbon::parse(
                $request->query('minggu', now()->toDateString())
            )->startOfWeek(Carbon::MONDAY);
        } catch (\Throwable) {
            $awalMinggu = now()->startOfWeek(Carbon::MONDAY);
        }

        $akhirMinggu = $awalMinggu->copy()->endOfWeek(Carbon::SUNDAY);

        $pekerja = User::query()
            ->where('role', User::ROLE_PEKERJA)
            ->where('is_active', true)
            ->where('id', '!=', $request->user()->id)
            ->when($request->filled('cari'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->cari . '%');
            })
            ->with(['schedules' => function ($query) use ($awalMinggu, $akhirMinggu) {
                $query->whereBetween('date', [
                    $awalMinggu->toDateString(),
                    $akhirMinggu->toDateString()
                ])
                ->orderBy('date')
                ->orderBy('start_time');
            }])
            ->orderBy('name')
            ->get();

        $tanggalMinggu = collect();

        for ($i = 0; $i < 7; $i++) {
            $tanggalMinggu->push($awalMinggu->copy()->addDays($i));
        }

        return view('pekerja.jadwal.semua', [
            'pekerja' => $pekerja,
            'tanggalMinggu' => $tanggalMinggu,
            'awalMinggu' => $awalMinggu,
            'akhirMinggu' => $akhirMinggu,
        ]);
    }
}
