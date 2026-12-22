<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHomestayReservasiRequest;
use App\Http\Requests\StoreTiketReservasiRequest;
use App\Models\Reservasi;
use Carbon\Carbon;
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
                'deskripsi' => 'Berlaku 1 hari · Buka [JAM]',
                'harga' => 25000,
            ],
            'tiket-anak' => [
                'slug' => 'tiket-anak',
                'nama' => 'Tiket Anak',
                'deskripsi' => 'Usia 3–12 tahun',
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
                'deskripsi' => '2 tamu · Wi-Fi, AC',
                'harga' => 450000,
                'gambar' => 'images/pondok-anggrek.png',
            ],
            'pondok-cempaka' => [
                'slug' => 'pondok-cempaka',
                'nama' => 'Pondok Cempaka',
                'deskripsi' => '4 tamu · 42 m²',
                'harga' => 650000,
                'gambar' => 'images/pondok-cempaka.png',
            ],
            'pondok-mawar' => [
                'slug' => 'pondok-mawar',
                'nama' => 'Pondok Mawar',
                'deskripsi' => '3 tamu · 28 m²',
                'harga' => 350000,
                'gambar' => 'images/pondok-mawar.png',
            ],
        ];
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

    public function homestay(): View
    {
        return view('pengunjung.reservasi.homestay', [
            'activeTab' => 'homestay',
            'homestayOptions' => array_values($this->homestayOptions()),
        ]);
    }

    public function storeHomestay(StoreHomestayReservasiRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $kamar = $this->homestayOptions()[$validated['kamar_slug']];

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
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
