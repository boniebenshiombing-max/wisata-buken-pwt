<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KonfirmasiPembayaranRequest;
use App\Models\FinanceEntry;
use App\Models\Reservasi;
use App\Services\FinanceService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    public function __construct(private readonly FinanceService $finance) {}

    public function index(Request $request): View
    {
        $search = $request->query('q');
        $status = $request->query('status', 'Semua status');

        $reservasis = Reservasi::query()
            ->where('jenis', 'homestay')
            ->where('status', '!=', Reservasi::STATUS_DIBATALKAN)
            ->filter($search, $status)
            ->orderByRaw('CASE WHEN status_pembayaran = ? THEN 0 ELSE 1 END', [Reservasi::PEMBAYARAN_MENUNGGU])
            ->orderByDesc('tanggal_reservasi')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $pendingBadgeCount = Reservasi::query()
            ->where('jenis', 'homestay')
            ->where('status_pembayaran', Reservasi::PEMBAYARAN_MENUNGGU)
            ->where('status', '!=', Reservasi::STATUS_DIBATALKAN)
            ->count();

        $statusOptions = [
            'Semua status',
            Reservasi::STATUS_DIKONFIRMASI,
            Reservasi::STATUS_SELESAI,
        ];

        $view = $request->routeIs('admin.reservasi-tiket.*')
            ? 'admin.reservasi-tiket.index'
            : 'admin.reservasi.index';

        return view($view, [
            'reservasis' => $reservasis,
            'search' => $search,
            'selectedStatus' => $status,
            'statusOptions' => $statusOptions,
            'pendingBadgeCount' => $pendingBadgeCount,
        ]);
    }

    /**
     * Konfirmasi pembayaran di tempat oleh Admin/Kasir via QRIS atau Tunai.
     */
    public function konfirmasiPembayaran(
        KonfirmasiPembayaranRequest $request,
        Reservasi $reservasi
    ): RedirectResponse {
        if ($reservasi->status === Reservasi::STATUS_DIBATALKAN) {
            return back()->withErrors([
                'pembayaran' => "Reservasi {$reservasi->kode_reservasi} sudah dibatalkan dan tidak dapat dibayar.",
            ]);
        }

        $metode = $request->validated('metode_pembayaran');

        DB::transaction(function () use ($reservasi, $metode) {
            $reservasi->update([
                'status_pembayaran' => Reservasi::PEMBAYARAN_LUNAS,
                'metode_pembayaran' => $metode,
                'dibayar_pada' => now(),
                'status' => $reservasi->status === Reservasi::STATUS_SELESAI
                    ? Reservasi::STATUS_SELESAI
                    : Reservasi::STATUS_DIKONFIRMASI,
            ]);

            $this->syncFinance($reservasi->fresh());
        });

        return back()->with(
            'pembayaran_sukses',
            "Pembayaran {$reservasi->kode_reservasi} ({$reservasi->nama_tamu}) via {$metode} berhasil dikonfirmasi!"
        );
    }

    private function syncFinance(Reservasi $reservasi): void
    {
        $source = $reservasi->jenis === 'homestay' ? 'homestay' : 'tiket';

        $this->finance->removeFor('homestay', $reservasi->id);
        $this->finance->removeFor('tiket', $reservasi->id);

        if ($reservasi->status_pembayaran !== Reservasi::PEMBAYARAN_LUNAS || $reservasi->status === Reservasi::STATUS_DIBATALKAN) {
            return;
        }

        $tanggal = $reservasi->dibayar_pada
            ? Carbon::parse($reservasi->dibayar_pada)->toDateString()
            : Carbon::parse($reservasi->tanggal_reservasi)->toDateString();

        $this->finance->record([
            'date' => $tanggal,
            'type' => FinanceEntry::TYPE_INCOME,
            'source' => $source,
            'source_id' => $reservasi->id,
            'reference' => $reservasi->kode_reservasi,
            'description' => 'Reservasi '.$reservasi->kode_reservasi.' - '.$reservasi->nama_layanan.' ('.$reservasi->nama_tamu.')',
            'payment_method' => strtolower((string) ($reservasi->metode_pembayaran ?? 'tunai')),
            'amount' => (int) $reservasi->total_harga,
            'created_by' => auth()->id(),
        ]);
    }
}
