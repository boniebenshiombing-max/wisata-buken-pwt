<?php

namespace App\Http\Controllers\Keuangan\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinanceEntry;
use App\Models\TicketTransaction;
use App\Models\TicketType;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(private readonly FinanceService $finance)
    {
    }

    public function index(Request $request): View
    {
        $query = TicketTransaction::query()->with(['ticketType', 'cashier'])->latest('id');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('buyer_name', 'like', "%{$search}%");
            });
        }

        if ($from = $request->query('dari')) {
            $query->whereDate('visit_date', '>=', $from);
        }

        if ($to = $request->query('sampai')) {
            $query->whereDate('visit_date', '<=', $to);
        }

        $total = (clone $query)->sum('total_price');
        $tickets = (clone $query)->sum('quantity');

        return view('admin.keuangan.transaksi.index', [
            'transactions' => $query->paginate(10)->withQueryString(),
            'total' => $total,
            'tickets' => $tickets,
            'filters' => [
                'q' => $request->query('q'),
                'dari' => $request->query('dari'),
                'sampai' => $request->query('sampai'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.keuangan.transaksi.form', [
            'transaction' => new TicketTransaction([
                'visit_date' => now(),
                'quantity' => 1,
                'payment_method' => 'tunai',
            ]),
            'ticketTypes' => TicketType::query()
                ->where('is_active', true)
                ->orderByDesc('price')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $type = TicketType::findOrFail($data['ticket_type_id']);

        $transaction = DB::transaction(function () use ($request, $data, $type) {
            return TicketTransaction::create([
                'cashier_id' => $request->user()->id,
                'ticket_type_id' => $type->id,
                'buyer_name' => $data['buyer_name'],
                'quantity' => $data['quantity'],
                'unit_price' => $type->price,
                'total_price' => $type->price * $data['quantity'],
                'visit_date' => $data['visit_date'],
                'payment_method' => $data['payment_method'],
            ]);
        });

        $this->syncFinance($transaction->fresh('ticketType'));

        return redirect()->route('admin.keuangan.transaksi.struk', $transaction)
            ->with('status', 'Transaksi tiket dicatat. Kode: '.$transaction->code);
    }

    public function show(TicketTransaction $transaction): View
    {
        return view('admin.keuangan.transaksi.struk', [
            'transaction' => $transaction->load(['ticketType', 'cashier']),
        ]);
    }

    public function edit(TicketTransaction $transaction): View
    {
        return view('admin.keuangan.transaksi.form', [
            'transaction' => $transaction,
            'ticketTypes' => TicketType::query()->orderByDesc('price')->get(),
        ]);
    }

    public function update(Request $request, TicketTransaction $transaction): RedirectResponse
    {
        $data = $this->validated($request);
        $type = TicketType::findOrFail($data['ticket_type_id']);

        DB::transaction(function () use ($transaction, $data, $type) {
            $transaction->update([
                'ticket_type_id' => $type->id,
                'buyer_name' => $data['buyer_name'],
                'quantity' => $data['quantity'],
                'unit_price' => $type->price,
                'total_price' => $type->price * $data['quantity'],
                'visit_date' => $data['visit_date'],
                'payment_method' => $data['payment_method'],
            ]);
        });

        $this->syncFinance($transaction->fresh('ticketType'));

        return redirect()->route('admin.keuangan.transaksi.index')
            ->with('status', 'Transaksi berhasil dikoreksi.');
    }

    public function destroy(TicketTransaction $transaction): RedirectResponse
    {
        DB::transaction(function () use ($transaction) {
            $this->finance->removeFor('tiket', $transaction->id);
            $transaction->delete();
        });

        return redirect()->route('admin.keuangan.transaksi.index')
            ->with('status', 'Transaksi '.$transaction->code.' dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'ticket_type_id' => ['required', 'exists:ticket_types,id'],
            'buyer_name' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'visit_date' => ['required', 'date'],
            'payment_method' => ['required', Rule::in(['tunai', 'qris'])],
        ]);
    }

    private function syncFinance(TicketTransaction $transaction): void
    {
        $this->finance->removeFor('tiket', $transaction->id);

        $visitDate = is_string($transaction->visit_date)
            ? $transaction->visit_date
            : $transaction->visit_date->toDateString();

        $this->finance->record([
            'date' => $visitDate,
            'type' => FinanceEntry::TYPE_INCOME,
            'source' => 'tiket',
            'source_id' => $transaction->id,
            'reference' => $transaction->code,
            'description' => 'Tiket '.$transaction->ticketType->name.' x'.$transaction->quantity.' - '.$transaction->buyer_name,
            'payment_method' => $transaction->payment_method,
            'amount' => $transaction->total_price,
            'created_by' => auth()->id(),
        ]);
    }
}