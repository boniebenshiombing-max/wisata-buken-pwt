<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHomestayReservasiRequest;
use App\Http\Requests\StoreTiketReservasiRequest;
use App\Models\Reservasi;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    /**
     * Daftar paket tiket kolam renang sesuai desain Wisata Buken.
     */
    private function tiketOptions(): array
    {
        return [
            'tiket-dewasa' => [
                'slug' => 'tiket-dewasa',
                'nama' => 'Tiket Dewasa',
                'deskripsi' => 'Untuk pengunjung usia diatas 5 tahun',
                'harga' => 25000,
            ],
            'tiket-anak' => [
                'slug' => 'tiket-anak',
                'nama' => 'Tiket Anak',
                'deskripsi' => 'Untuk anak usia maksimal 5 tahun',
                'harga' => 15000,
            ],
            'tiket-rombongan' => [
                'slug' => 'tiket-rombongan',
                'nama' => 'Tiket Rombongan',
                'deskripsi' => 'Min. 10 orang',
                'harga' => 20000,
            ],
        ];
    }

    /**
     * Daftar kamar homestay sesuai desain Wisata Buken.
     */
    private function homestayOptions(): array
    {
        return [
            'pondok-anggrek' => [
                'slug' => 'pondok-anggrek',
                'nama' => 'Pondok Anggrek',
                'deskripsi' => 'Wi-Fi, AC',
                'harga' => 450000,
                'gambar' => 'images/pondok-anggrek.png',
                'unit' => 3,
            ],
            'pondok-cempaka' => [
                'slug' => 'pondok-cempaka',
                'nama' => 'Pondok Cempaka',
                'deskripsi' => 'Wi-Fi, AC',
                'harga' => 650000,
                'gambar' => 'images/pondok-cempaka.png',
                'unit' => 2,
            ],
            'pondok-mawar' => [
                'slug' => 'pondok-mawar',
                'nama' => 'Pondok Mawar',
                'deskripsi' => 'Wi-Fi, AC',
                'harga' => 350000,
                'gambar' => 'images/pondok-mawar.png',
                'unit' => 1,
            ],
        ];
    }

    public function beranda(): View
    {
        $kamarTersedia = [];
        $checkIn = Carbon::today();
        $checkOut = Carbon::tomorrow();

        foreach ($this->homestayOptions() as $slug => $kamar) {
            $kamarTersedia[$slug] = $this->kamarTersedia($kamar, $checkIn, $checkOut);
        }

        return view('pengunjung.beranda', [
            'kamarTersedia' => $kamarTersedia,
        ]);
    }

    public function tiket(): View
    {
        return view('pengunjung.reservasi.tiket', [
            'activeTab' => 'tiket',
            'tiketOptions' => array_values($this->tiketOptions()),
        ]);
    }

    public function storeTiket(StoreTiketReservasiRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $tiket = $this->tiketOptions()[$validated['tiket_slug']];
        $jumlah = (int) $validated['jumlah_tiket'];
        $totalHarga = $jumlah * $tiket['harga'];

        $reservasi = Reservasi::create([
            'kode_reservasi' => Reservasi::generateUniqueCode(),
            'nama_tamu' => $validated['nama_pemesan'],
            'no_hp' => $validated['no_hp'],
            'jenis' => 'tiket',
            'nama_layanan' => $tiket['nama'],
            'tanggal_reservasi' => Carbon::parse($validated['tanggal_kunjungan'])->toDateString(),
            'tanggal_checkout' => null,
            'jumlah_tamu' => $jumlah,
            'harga_per_malam' => $tiket['harga'],
            'total_harga' => $totalHarga,
            'status' => Reservasi::STATUS_MENUNGGU,
            'status_pembayaran' => Reservasi::PEMBAYARAN_MENUNGGU,
            'metode_pembayaran' => null,
            'dibayar_pada' => null,
            'avatar_path' => 'images/avatar-male.png',
        ]);

        return redirect()
            ->route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi])
            ->with('reservasi_baru', true);
    }

    public function homestay(Request $request): View
    {
        $homestayOptions = $this->homestayOptions();
        $kamarSlug = (string) $request->query('kamar', 'pondok-anggrek');

        if (! array_key_exists($kamarSlug, $homestayOptions)) {
            $kamarSlug = 'pondok-anggrek';
        }

        return view('pengunjung.reservasi.homestay', [
            'activeTab' => 'homestay',
            'homestayOptions' => array_values($homestayOptions),
            'selectedRoomSlug' => $kamarSlug,
        ]);
    }

    public function storeHomestay(StoreHomestayReservasiRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $kamar = $this->homestayOptions()[$validated['kamar_slug']];

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);

        if (! $this->kamarTersedia($kamar, $checkIn, $checkOut)) {
            return back()
                ->withInput()
                ->withErrors(['kamar_slug' => "{$kamar['nama']} sudah penuh pada tanggal tersebut. Silakan pilih kamar atau tanggal lain."]);
        }

        $malam = max(1, $checkIn->diffInDays($checkOut));
        $totalHarga = $malam * $kamar['harga'];

        $reservasi = Reservasi::create([
            'kode_reservasi' => Reservasi::generateUniqueCode(),
            'nama_tamu' => $validated['nama_pemesan'],
            'no_hp' => $validated['no_hp'],
            'jenis' => 'homestay',
            'nama_layanan' => $kamar['nama'],
            'tanggal_reservasi' => $checkIn->toDateString(),
            'tanggal_checkout' => $checkOut->toDateString(),
            'jumlah_tamu' => $validated['jumlah_tamu'],
            'harga_per_malam' => $kamar['harga'],
            'total_harga' => $totalHarga,
            'status' => Reservasi::STATUS_MENUNGGU,
            'status_pembayaran' => Reservasi::PEMBAYARAN_MENUNGGU,
            'metode_pembayaran' => null,
            'dibayar_pada' => null,
            'avatar_path' => 'images/avatar-male.png',
        ]);

        return redirect()
            ->route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi])
            ->with('reservasi_baru', true);
    }

    private function kamarTersedia(
        array $kamar,
        CarbonInterface $checkIn,
        CarbonInterface $checkOut,
        ?int $excludeReservasiId = null
    ): bool {
        $reservasiAktif = Reservasi::query()
            ->where('jenis', 'homestay')
            ->where('nama_layanan', $kamar['nama'])
            ->where('status', '!=', Reservasi::STATUS_DIBATALKAN)
            ->whereDate('tanggal_reservasi', '<', $checkOut->toDateString())
            ->whereDate('tanggal_checkout', '>', $checkIn->toDateString())
            ->when($excludeReservasiId !== null, fn ($query) => $query->where('id', '!=', $excludeReservasiId))
            ->count();

        return $reservasiAktif < $kamar['unit'];
    }

    /**
     * Tampilkan halaman bukti & kode reservasi otomatis untuk ditunjukkan ke Admin/Kasir.
     */
    public function bukti(string $kode): View
    {
        $reservasi = Reservasi::where('kode_reservasi', strtoupper($kode))->firstOrFail();

        return view('pengunjung.reservasi.bukti', [
            'reservasi' => $reservasi,
        ]);
    }

    public function edit(string $kode): View|RedirectResponse
    {
        $reservasi = Reservasi::where('kode_reservasi', strtoupper($kode))->firstOrFail();

        if ($reservasi->status !== Reservasi::STATUS_MENUNGGU || $reservasi->sudah_lunas) {
            return redirect()->route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi])
                ->withErrors(['pembaruan' => 'Reservasi hanya bisa diubah saat masih menunggu pembayaran.']);
        }

        return view('pengunjung.reservasi.edit', ['reservasi' => $reservasi]);
    }

    public function update(Request $request, string $kode): RedirectResponse
    {
        $reservasi = Reservasi::where('kode_reservasi', strtoupper($kode))->firstOrFail();

        if ($reservasi->status !== Reservasi::STATUS_MENUNGGU || $reservasi->sudah_lunas) {
            return redirect()->route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi])
                ->withErrors(['pembaruan' => 'Reservasi hanya bisa diubah saat masih menunggu pembayaran.']);
        }

        $rules = [
            'nama_tamu' => ['required', 'string', 'min:2', 'max:120'],
            'no_hp' => ['required', 'string', 'min:8', 'max:20'],
            'tanggal_reservasi' => ['required', 'date', 'after_or_equal:today'],
            'jumlah_tamu' => ['required', 'integer', 'min:1', 'max:200'],
        ];

        if ($reservasi->jenis === 'homestay') {
            $rules['tanggal_checkout'] = ['required', 'date', 'after:tanggal_reservasi'];
            $rules['jumlah_tamu'] = ['required', 'integer', 'min:1', 'max:10'];
        } elseif ($reservasi->nama_layanan === 'Tiket Rombongan') {
            $rules['jumlah_tamu'] = ['required', 'integer', 'min:10', 'max:200'];
        }

        $data = $request->validate($rules);

        if ($reservasi->jenis === 'homestay') {
            $kamar = collect($this->homestayOptions())->firstWhere('nama', $reservasi->nama_layanan);
            $checkIn = Carbon::parse($data['tanggal_reservasi']);
            $checkOut = Carbon::parse($data['tanggal_checkout']);

            if (! $kamar || ! $this->kamarTersedia($kamar, $checkIn, $checkOut, $reservasi->id)) {
                return back()->withInput()->withErrors([
                    'tanggal_reservasi' => 'Kamar tidak tersedia pada rentang tanggal tersebut.',
                ]);
            }

            $totalHarga = max(1, $checkIn->diffInDays($checkOut)) * $reservasi->harga_per_malam;
        } else {
            $data['tanggal_checkout'] = null;
            $totalHarga = (int) $data['jumlah_tamu'] * $reservasi->harga_per_malam;
        }

        $reservasi->update([
            'nama_tamu' => $data['nama_tamu'],
            'no_hp' => $data['no_hp'],
            'tanggal_reservasi' => $data['tanggal_reservasi'],
            'tanggal_checkout' => $data['tanggal_checkout'] ?? null,
            'jumlah_tamu' => $data['jumlah_tamu'],
            'total_harga' => $totalHarga,
        ]);

        return redirect()->route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi])
            ->with('pembaruan_sukses', 'Detail reservasi berhasil diperbarui.');
    }

    public function batalkan(string $kode): RedirectResponse
    {
        $reservasi = Reservasi::where('kode_reservasi', strtoupper($kode))->firstOrFail();

        if ($reservasi->status !== Reservasi::STATUS_MENUNGGU || $reservasi->sudah_lunas) {
            return redirect()
                ->route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi])
                ->withErrors(['pembatalan' => 'Reservasi ini tidak dapat dibatalkan karena statusnya sudah berubah.']);
        }

        $reservasi->update([
            'status' => Reservasi::STATUS_DIBATALKAN,
        ]);

        return redirect()
            ->route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi])
            ->with('pembatalan_sukses', 'Reservasi berhasil dibatalkan.');
    }

    /**
     * Cek status kode reservasi dari input pengunjung.
     */
    public function cekKode(Request $request): RedirectResponse
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));

        if ($kode === '') {
            return back()->withErrors(['kode' => 'Masukkan kode reservasi untuk mengecek status.']);
        }

        $reservasi = Reservasi::where('kode_reservasi', $kode)->first();

        if (! $reservasi) {
            return back()->withErrors(['kode' => "Kode reservasi {$kode} tidak ditemukan."]);
        }

        return redirect()->route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi]);
    }
}
