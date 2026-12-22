<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KonfirmasiPembayaranRequest;
use App\Http\Requests\StoreManualReservasiRequest;
use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    public function storeManual(StoreManualReservasiRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Reservasi::create([
            'kode_reservasi' => Reservasi::generateUniqueCode(),
            'nama_tamu' => $data['nama_tamu'],
            'no_hp' => $data['no_hp'] ?? null,
            'jenis' => $data['jenis'],
            'nama_layanan' => $data['nama_layanan'],
            'tanggal_reservasi' => $data['tanggal_reservasi'],
            'tanggal_checkout' => $data['tanggal_checkout'] ?? null,
            'jumlah_tamu' => $data['jumlah_tamu'],
            'harga_per_malam' => $data['harga_per_malam'],
            'total_harga' => $data['total_harga'],
            'status' => Reservasi::STATUS_MENUNGGU,
            'status_pembayaran' => Reservasi::PEMBAYARAN_MENUNGGU,
            'metode_pembayaran' => null,
            'dibayar_pada' => null,
            'avatar_path' => 'images/avatar-male.png',
        ]);

        return redirect()
            ->route('admin.reservasi.index')
            ->with('reservasi_manual_sukses', 'Reservasi manual berhasil ditambahkan.');
    }

    public function index(Request $request): View
    {
        $search = $request->query('q');
        $status = $request->query('status', 'Semua status');

        $reservasis = Reservasi::query()
            ->filter($search, $status)
            ->orderByRaw("CASE WHEN status_pembayaran = ? THEN 0 ELSE 1 END", [Reservasi::PEMBAYARAN_MENUNGGU])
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
            Reservasi::STATUS_MENUNGGU,
            Reservasi::STATUS_DIKONFIRMASI,
            Reservasi::STATUS_SELESAI,
            Reservasi::STATUS_DIBATALKAN,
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
