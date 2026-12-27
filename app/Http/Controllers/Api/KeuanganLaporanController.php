<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinanceEntry;
use App\Services\FinanceService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class KeuanganLaporanController extends Controller
{
    public function __construct(private readonly FinanceService $finance)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = $this->month($validated['bulan'] ?? null);
        $entries = $this->entries($month);

        $income = (int) $entries->where('type', FinanceEntry::TYPE_INCOME)->sum('amount');
        $expense = (int) $entries->where('type', FinanceEntry::TYPE_EXPENSE)->sum('amount');
        $profit = $income - $expense;

        $bySource = $entries->groupBy('source')->map(fn ($group) => [
            'income'  => (int) $group->where('type', FinanceEntry::TYPE_INCOME)->sum('amount'),
            'expense' => (int) $group->where('type', FinanceEntry::TYPE_EXPENSE)->sum('amount'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan keuangan berhasil dimuat.',
            'data'    => [
                'bulan'        => $month->format('Y-m'),
                'excel_exists' => $this->finance->exists(),
                'summary'      => [
                    'pemasukan'   => $income,
                    'pengeluaran' => $expense,
                    'laba_bersih' => $profit,
                ],
                'by_source'    => $bySource,
                'entries'      => $entries->map(fn (FinanceEntry $entry) => [
                    'id'          => $entry->id,
                    'tanggal'     => optional($entry->date)->format('Y-m-d'),
                    'type'        => $entry->type,
                    'source'      => $entry->source,
                    'amount'      => (int) $entry->amount,
                    'description' => $entry->description ?? null,
                    'reference'   => $entry->reference ?? null,
                    'creator'     => $entry->creator ? [
                        'id'   => $entry->creator->id,
                        'name' => $entry->creator->name,
                    ] : null,
                ])->values(),
            ],
        ]);
    }

    public function export(Request $request): BinaryFileResponse|JsonResponse
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = $this->month($validated['bulan'] ?? null);

        try {
            $this->finance->rebuild();
            $path = $this->finance->path();

            if (! is_file($path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File Excel laporan keuangan tidak ditemukan.',
                ], 404);
            }

            return response()->download(
                $path,
                'laporan-keuangan-' . $month->format('Y-m') . '.xlsx'
            );
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengekspor laporan keuangan.',
                'error'   => app()->hasDebugModeEnabled() ? $e->getMessage() : null,
            ], 500);
        }
    }

    private function month(?string $value): Carbon
    {
        if (! $value) {
            return now()->startOfMonth();
        }

        try {
            return Carbon::createFromFormat('Y-m', $value)->startOfMonth();
        } catch (Throwable) {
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