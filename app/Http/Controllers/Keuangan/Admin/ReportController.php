<?php

namespace App\Http\Controllers\Keuangan\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinanceEntry;
use App\Services\FinanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct(private readonly FinanceService $finance)
    {
    }

    public function index(Request $request): View
    {
        $month = $this->month($request);
        $entries = $this->entries($month);

        $income = $entries->where('type', FinanceEntry::TYPE_INCOME)->sum('amount');
        $expense = $entries->where('type', FinanceEntry::TYPE_EXPENSE)->sum('amount');

        return view('admin.keuangan.laporan.index', [
            'entries' => $entries,
            'month' => $month->format('Y-m'),
            'income' => $income,
            'expense' => $expense,
            'profit' => $income - $expense,
            'bySource' => $entries->groupBy('source')->map(fn ($group) => [
                'income' => $group->where('type', FinanceEntry::TYPE_INCOME)->sum('amount'),
                'expense' => $group->where('type', FinanceEntry::TYPE_EXPENSE)->sum('amount'),
            ]),
            'excelExists' => $this->finance->exists(),
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $this->finance->rebuild();

        return response()->download(
            $this->finance->path(),
            'laporan-keuangan-'.$this->month($request)->format('Y-m').'.xlsx'
        );
    }

    private function month(Request $request): Carbon
    {
        $value = (string) $request->query('bulan', now()->format('Y-m'));

        try {
            return Carbon::createFromFormat('Y-m', $value)->startOfMonth();
        } catch (\Throwable) {
            return now()->startOfMonth();
        }
    }

    private function entries(Carbon $month): \Illuminate\Database\Eloquent\Collection
    {
        return FinanceEntry::query()
            ->with('creator')
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->orderBy('date')
            ->orderBy('id')
            ->get();
    }
}
