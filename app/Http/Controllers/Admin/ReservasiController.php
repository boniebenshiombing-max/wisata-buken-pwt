<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KonfirmasiPembayaranRequest;
use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $status = $request->query('status', 'Semua status');

        $reservasis = Reservasi::query()
            ->where('status', '!=', Reservasi::STATUS_DIBATALKAN)
            ->filter($search, $status)
            ->orderByRaw('CASE WHEN status_pembayaran = ? THEN 0 ELSE 1 END', [Reservasi::PEMBAYARAN_MENUNGGU])
            ->orderByDesc('tanggal_reservasi')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $pendingBadgeCount = Reservasi::query()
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

        $reservasi->update([
            'status_pembayaran' => Reservasi::PEMBAYARAN_LUNAS,
            'metode_pembayaran' => $metode,
            'dibayar_pada' => now(),
            'status' => $reservasi->status === Reservasi::STATUS_SELESAI
                ? Reservasi::STATUS_SELESAI
                : Reservasi::STATUS_DIKONFIRMASI,
        ]);

        return back()->with(
            'pembayaran_sukses',
            "Pembayaran {$reservasi->kode_reservasi} ({$reservasi->nama_tamu}) via {$metode} berhasil dikonfirmasi!"
        );
    }
}
