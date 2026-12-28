<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinanceEntry;
use App\Models\Reservasi;
use App\Services\FinanceService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservasiCrudController extends Controller
{
    private const LODGE_PRICES = [
        'Pondok Anggrek' => 450000,
        'Pondok Cempaka' => 650000,
        'Pondok Mawar' => 350000,
    ];

    public function __construct(private readonly FinanceService $finance) {}

    public function create(): View
    {
        return view('admin.reservasi.form', [
            'reservasi' => new Reservasi([
                'jenis' => 'homestay',
                'nama_layanan' => 'Pondok Anggrek',
                'tanggal_reservasi' => today()->toDateString(),
                'tanggal_checkout' => today()->addDay()->toDateString(),
                'jumlah_tamu' => 1,
                'harga_per_malam' => 450000,
            ]),
            'isEditing' => false,
            'lodges' => self::LODGE_PRICES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $reservasi = Reservasi::create($this->reservationAttributes($data));

        return redirect()->route('admin.reservasi.index')
            ->with('crud_sukses', "Reservasi {$reservasi->kode_reservasi} berhasil dibuat.");
    }

    public function edit(Reservasi $reservasi): View
    {
        return view('admin.reservasi.form', [
            'reservasi' => $reservasi,
            'isEditing' => true,
            'lodges' => self::LODGE_PRICES,
        ]);
    }

    public function update(Request $request, Reservasi $reservasi): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($reservasi, $data): void {
            $reservasi->update($this->reservationAttributes($data, $reservasi));
            $this->syncFinance($reservasi->fresh());
        });

        return redirect()->route('admin.reservasi.index')
            ->with('crud_sukses', "Reservasi {$reservasi->kode_reservasi} berhasil diperbarui.");
    }

    public function destroy(Reservasi $reservasi): RedirectResponse
    {
        if ($reservasi->status === Reservasi::STATUS_DIBATALKAN) {
            return back()->with('crud_sukses', 'Reservasi tersebut sudah diarsipkan.');
        }

        DB::transaction(function () use ($reservasi): void {
            $reservasi->update(['status' => Reservasi::STATUS_DIBATALKAN]);
            $this->syncFinance($reservasi->fresh());
        });

        return redirect()->route('admin.reservasi.index')
            ->with('crud_sukses', "Reservasi {$reservasi->kode_reservasi} diarsipkan. Data tetap tersimpan di database.");
    }

    /**
     * @return array{jenis: string, nama_tamu: string, no_hp: ?string, nama_layanan: string, tanggal_reservasi: string, tanggal_checkout: ?string, jumlah_tamu: int, harga_per_malam: int}
     */
    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'jenis' => ['required', Rule::in(['tiket', 'homestay'])],
            'nama_tamu' => ['required', 'string', 'min:2', 'max:120'],
            'no_hp' => ['nullable', 'string', 'min:8', 'max:20'],
            'nama_layanan' => ['required', Rule::in(array_keys(self::LODGE_PRICES))],
            'tanggal_reservasi' => ['required', 'date'],
            'tanggal_checkout' => ['nullable', 'required_if:jenis,homestay', 'date', 'after:tanggal_reservasi'],
            'jumlah_tamu' => ['required', 'integer', 'min:1', 'max:200'],
        ]);

        $data['harga_per_malam'] = self::LODGE_PRICES[$data['nama_layanan']];

        return $data;
    }

    /**
     * @param  array{jenis: string, nama_tamu: string, no_hp: ?string, nama_layanan: string, tanggal_reservasi: string, tanggal_checkout: ?string, jumlah_tamu: int, harga_per_malam: int}  $data
     * @return array<string, mixed>
     */
    private function reservationAttributes(array $data, ?Reservasi $existing = null): array
    {
        $quantity = (int) $data['jumlah_tamu'];
        $price = (int) $data['harga_per_malam'];
        $nights = $data['jenis'] === 'homestay'
            ? max(1, Carbon::parse($data['tanggal_reservasi'])->diffInDays(Carbon::parse($data['tanggal_checkout'])))
            : 1;

        return [
            'kode_reservasi' => $existing?->kode_reservasi ?? Reservasi::generateUniqueCode(),
            'nama_tamu' => $data['nama_tamu'],
            'no_hp' => $data['no_hp'],
            'jenis' => $data['jenis'],
            'nama_layanan' => $data['nama_layanan'],
            'tanggal_reservasi' => $data['tanggal_reservasi'],
            'tanggal_checkout' => $data['jenis'] === 'homestay' ? $data['tanggal_checkout'] : null,
            'jumlah_tamu' => $quantity,
            'harga_per_malam' => $price,
            'total_harga' => $price * ($data['jenis'] === 'tiket' ? $quantity : $nights),
            'status' => $existing?->status ?? Reservasi::STATUS_MENUNGGU,
            'status_pembayaran' => $existing?->status_pembayaran ?? Reservasi::PEMBAYARAN_MENUNGGU,
            'metode_pembayaran' => $existing?->metode_pembayaran,
            'dibayar_pada' => $existing?->dibayar_pada,
            'avatar_path' => $existing?->avatar_path ?? 'images/avatar-male.png',
        ];
    }

    private function syncFinance(Reservasi $reservasi): void
    {
        $source = $reservasi->jenis === 'homestay' ? 'homestay' : 'tiket';

        $this->finance->removeFor('homestay', $reservasi->id);
        $this->finance->removeFor('tiket', $reservasi->id);

        if (! $reservasi->sudah_lunas || $reservasi->status === Reservasi::STATUS_DIBATALKAN) {
            return;
        }

        $this->finance->record([
            'date' => $reservasi->dibayar_pada?->toDateString() ?? $reservasi->tanggal_reservasi->toDateString(),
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
