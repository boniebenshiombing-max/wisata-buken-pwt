<?php

namespace App\Http\Controllers\Pekerja\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->month($request);

        $query = WorkSchedule::query()
            ->with('user')
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->orderBy('date')
            ->orderBy('start_time');

        if ($employee = $request->query('karyawan')) {
            $query->where('user_id', $employee);
        }

        return view('admin.pekerjaan.jadwal.index', [
            'schedules' => $query->get()->groupBy(fn (WorkSchedule $schedule) => $schedule->date->toDateString()),
            'employees' => $this->employees(),
            'month' => $month->format('Y-m'),
            'employeeFilter' => $request->query('karyawan'),
        ]);
    }

    public function create(): View
    {
        return view('admin.pekerjaan.jadwal.form', [
            'schedule' => new WorkSchedule([
                'date' => now(),
                'shift' => 'pagi',
                'start_time' => '08:00',
                'end_time' => '16:00',
            ]),
            'employees' => $this->employees(),
            'shifts' => WorkSchedule::SHIFTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        WorkSchedule::create([
            ...$data,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.pekerjaan.jadwal.index', ['bulan' => substr($data['date'], 0, 7)])
            ->with('status', 'Jadwal shift ditambahkan.');
    }

    public function edit(WorkSchedule $schedule): View
    {
        return view('admin.pekerjaan.jadwal.form', [
            'schedule' => $schedule,
            'employees' => $this->employees(),
            'shifts' => WorkSchedule::SHIFTS,
        ]);
    }

    public function update(Request $request, WorkSchedule $schedule): RedirectResponse
    {
        $schedule->update($this->validated($request, $schedule));

        return redirect()->route('admin.pekerjaan.jadwal.index', ['bulan' => $schedule->date->format('Y-m')])
            ->with('status', 'Jadwal shift diperbarui.');
    }

    public function destroy(WorkSchedule $schedule): RedirectResponse
    {
        $month = $schedule->date->format('Y-m');
        $schedule->delete();

        return redirect()->route('admin.pekerjaan.jadwal.index', ['bulan' => $month])
            ->with('status', 'Jadwal shift dihapus.');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, User>
     */
    private function employees(): \Illuminate\Database\Eloquent\Collection
    {
        return User::query()
            ->whereIn('role', [User::ROLE_PEKERJA, User::ROLE_ADMIN])
            ->orderBy('name')
            ->get();
    }

    private function month(Request $request): \Carbon\Carbon
    {
        try {
            return \Carbon\Carbon::createFromFormat('Y-m', (string) $request->query('bulan', now()->format('Y-m')))->startOfMonth();
        } catch (\Throwable) {
            return now()->startOfMonth();
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?WorkSchedule $schedule = null): array
    {
        return $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->whereIn('role', [User::ROLE_PEKERJA, User::ROLE_ADMIN]),
                Rule::unique('work_schedules')->where(fn ($query) => $query
                    ->where('user_id', $request->integer('user_id'))
                    ->where('date', $request->input('date'))
                    ->where('shift', $request->input('shift'))
                )->ignore($schedule?->id),
            ],
            'date' => ['required', 'date'],
            'shift' => ['required', Rule::in(WorkSchedule::SHIFTS)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'area' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'user_id.unique' => 'Pekerja ini sudah punya shift yang sama di tanggal tersebut.',
        ], [
            'user_id' => 'pekerja',
            'start_time' => 'jam mulai',
            'end_time' => 'jam selesai',
        ]);
    }
}
