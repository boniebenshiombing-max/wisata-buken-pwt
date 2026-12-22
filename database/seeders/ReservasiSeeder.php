<?php

namespace Database\Seeders;

use App\Models\Reservasi;
use Illuminate\Database\Seeder;

class ReservasiSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode_reservasi' => 'BKN-20261024-0001',
                'nama_tamu' => 'Indra Wijayanto',
                'no_hp' => '0812-3456-7801',
                'jenis' => 'homestay',
                'nama_layanan' => 'Pondok Anggrek',
                'tanggal_reservasi' => '2026-10-24',
                'tanggal_checkout' => '2026-10-26',
                'jumlah_tamu' => 2,
                'harga_per_malam' => 450000,
                'total_harga' => 900000,
                'status' => Reservasi::STATUS_MENUNGGU,
                'status_pembayaran' => Reservasi::PEMBAYARAN_MENUNGGU,
                'metode_pembayaran' => null,
                'dibayar_pada' => null,
                'avatar_path' => 'images/avatar-male.png',
            ],
            [
                'kode_reservasi' => 'BKN-20261024-0002',
                'nama_tamu' => 'Siti Aminah',
                'no_hp' => '0812-3456-7802',
                'jenis' => 'homestay',
                'nama_layanan' => 'Pondok Cempaka',
                'tanggal_reservasi' => '2026-10-24',
                'tanggal_checkout' => '2026-10-25',
                'jumlah_tamu' => 4,
                'harga_per_malam' => 650000,
                'total_harga' => 650000,
                'status' => Reservasi::STATUS_DIKONFIRMASI,
                'status_pembayaran' => Reservasi::PEMBAYARAN_LUNAS,
                'metode_pembayaran' => Reservasi::METODE_QRIS,
                'dibayar_pada' => '2026-10-24 09:30:00',
                'avatar_path' => 'images/avatar-female.png',
            ],
            [
                'kode_reservasi' => 'BKN-20261020-0003',
                'nama_tamu' => 'Daniel Wibowo',
                'no_hp' => '0812-3456-7803',
                'jenis' => 'homestay',
                'nama_layanan' => 'Pondok Mawar',
                'tanggal_reservasi' => '2026-10-20',
                'tanggal_checkout' => '2026-10-22',
                'jumlah_tamu' => 3,
                'harga_per_malam' => 350000,
                'total_harga' => 700000,
                'status' => Reservasi::STATUS_SELESAI,
                'status_pembayaran' => Reservasi::PEMBAYARAN_LUNAS,
                'metode_pembayaran' => Reservasi::METODE_TUNAI,
                'dibayar_pada' => '2026-10-20 10:15:00',
                'avatar_path' => 'images/avatar-female.png',
            ],
            [
                'kode_reservasi' => 'BKN-20261017-0004',
                'nama_tamu' => 'Rina Wulandari',
                'no_hp' => '0812-3456-7804',
                'jenis' => 'homestay',
                'nama_layanan' => 'Pondok Anggrek',
                'tanggal_reservasi' => '2026-10-17',
                'tanggal_checkout' => '2026-10-18',
                'jumlah_tamu' => 2,
                'harga_per_malam' => 450000,
                'total_harga' => 450000,
                'status' => Reservasi::STATUS_DIBATALKAN,
                'status_pembayaran' => Reservasi::PEMBAYARAN_MENUNGGU,
                'metode_pembayaran' => null,
                'dibayar_pada' => null,
                'avatar_path' => 'images/avatar-female.png',
            ],
            [
                'kode_reservasi' => 'BKN-20261023-0005',
                'nama_tamu' => 'Agus Pratama',
                'no_hp' => '0812-3456-7805',
                'jenis' => 'homestay',
                'nama_layanan' => 'Pondok Cempaka',
                'tanggal_reservasi' => '2026-10-23',
                'tanggal_checkout' => '2026-10-25',
                'jumlah_tamu' => 4,
                'harga_per_malam' => 650000,
                'total_harga' => 1300000,
                'status' => Reservasi::STATUS_DIKONFIRMASI,
                'status_pembayaran' => Reservasi::PEMBAYARAN_LUNAS,
                'metode_pembayaran' => Reservasi::METODE_QRIS,
                'dibayar_pada' => '2026-10-23 11:00:00',
                'avatar_path' => 'images/avatar-male.png',
            ],
            [
                'kode_reservasi' => 'BKN-20261024-0006',
                'nama_tamu' => 'Dewi Lestari',
                'no_hp' => '0812-3456-7806',
                'jenis' => 'tiket',
                'nama_layanan' => 'Tiket Dewasa',
                'tanggal_reservasi' => '2026-10-24',
                'tanggal_checkout' => null,
                'jumlah_tamu' => 2,
                'harga_per_malam' => 25000,
                'total_harga' => 50000,
                'status' => Reservasi::STATUS_SELESAI,
                'status_pembayaran' => Reservasi::PEMBAYARAN_LUNAS,
                'metode_pembayaran' => Reservasi::METODE_TUNAI,
                'dibayar_pada' => '2026-10-24 08:45:00',
                'avatar_path' => 'images/avatar-female.png',
            ],
        ];

        foreach ($items as $item) {
            Reservasi::updateOrCreate(
                ['kode_reservasi' => $item['kode_reservasi']],
                $item
            );
        }
    }
}
