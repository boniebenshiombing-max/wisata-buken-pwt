<?php

namespace App\Http\Controllers\Pekerja\Worker;

use App\Http\Controllers\Controller;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('pekerja.dashboard', [
            'today' => $user->schedules()->whereDate('date', today())->orderBy('start_time')->get(),
            'upcoming' => $user->schedules()
                ->whereDate('date', '>', today())
                ->whereDate('date', '<=', today()->addDays(7))
                ->orderBy('date')
                ->orderBy('start_time')
                ->get(),
            'totalThisMonth' => $user->schedules()
                ->whereYear('date', now()->year)
                ->whereMonth('date', now()->month)
                ->count(),
        ]);
    }
}
