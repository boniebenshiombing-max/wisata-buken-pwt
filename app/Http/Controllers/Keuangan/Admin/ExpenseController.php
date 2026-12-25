<?php

namespace App\Http\Controllers\Keuangan\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\FinanceEntry;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function __construct(private readonly FinanceService $finance)
    {
    }

    public function index(Request $request): View
    {
        $query = Expense::query()->with('creator')->latest('date')->latest('id');

        if ($month = $request->query('bulan')) {
            $query->whereYear('date', substr($month, 0, 4))
                ->whereMonth('date', substr($month, 5, 2));
        }

        $total = (clone $query)->sum('amount');

        return view('admin.keuangan.pengeluaran.index', [
            'expenses' => $query->paginate(10)->withQueryString(),
            'total' => $total,
            'month' => $request->query('bulan', now()->format('Y-m')),
        ]);
    }

    public function create(): View
    {
        return view('admin.keuangan.pengeluaran.form', [
            'expense' => new Expense([
                'date' => now(),
                'payment_method' => 'tunai',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $expense = Expense::create([
            ...$data,
            'created_by' => $request->user()->id,
        ]);

        $this->syncFinance($expense);

        return redirect()->route('admin.keuangan.pengeluaran.index')
            ->with('status', 'Pengeluaran dicatat dan dikirim ke Excel.');
    }

    public function edit(Expense $expense): View
    {
        return view('admin.keuangan.pengeluaran.form', [
            'expense' => $expense,
        ]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($this->validated($request));
        $this->syncFinance($expense->fresh());

        return redirect()->route('admin.keuangan.pengeluaran.index')
            ->with('status', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $this->finance->removeFor('pengeluaran', $expense->id);
        $expense->delete();

        return redirect()->route('admin.keuangan.pengeluaran.index')
            ->with('status', 'Pengeluaran dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'date' => ['required', 'date'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:180'],
            'amount' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', Rule::in(['tunai', 'qris', 'transfer'])],
        ]);
    }

    private function syncFinance(Expense $expense): void
    {
        $this->finance->removeFor('pengeluaran', $expense->id);

        $this->finance->record([
            'date' => $expense->date->toDateString(),
            'type' => FinanceEntry::TYPE_EXPENSE,
            'source' => 'pengeluaran',
            'source_id' => $expense->id,
            'reference' => 'PGL-'.str_pad((string) $expense->id, 4, '0', STR_PAD_LEFT),
            'description' => $expense->category.' - '.$expense->description,
            'payment_method' => $expense->payment_method,
            'amount' => $expense->amount,
            'created_by' => auth()->id() ?? $expense->created_by,
        ]);
    }
}
