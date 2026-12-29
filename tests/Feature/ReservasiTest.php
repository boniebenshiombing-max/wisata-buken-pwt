<?php

namespace Tests\Feature;

use App\Models\Reservasi;
use App\Models\User;
use Database\Seeders\ReservasiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservasiTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): self
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        return $this->actingAs($admin);
    }

    public function test_halaman_admin_reservasi_menampilkan_daftar_tamu_dan_cari_kode(): void
    {
        $this->seed(ReservasiSeeder::class);
        $this->actingAsAdmin();

        $response = $this->get(route('admin.reservasi.index'));
        $response->assertOk();
        $response->assertSee('Indra Wijayanto');
        $response->assertSee('BKN-20261024-0001');
        $response->assertDontSee('Rina Wulandari');

        $byCode = $this->get(route('admin.reservasi.index', [
            'q' => 'BKN-20261024-0002',
        ]));
        $byCode->assertOk();
        $byCode->assertSee('Siti Aminah');
        $byCode->assertDontSee('Indra Wijayanto');
    }

    public function test_pengunjung_tiket_otomatis_mendapat_kode_reservasi_menunggu_pembayaran(): void
    {
        $response = $this->post(route('pengunjung.reservasi.tiket.store'), [
            'tiket_slug' => 'tiket-dewasa',
            'tanggal_kunjungan' => now()->addDay()->toDateString(),
            'jumlah_tiket' => 3,
            'nama_pemesan' => 'Andi Wijaya',
            'no_hp' => '081299998888',
        ]);

        $reservasi = Reservasi::where('nama_tamu', 'Andi Wijaya')->firstOrFail();

        $this->assertStringStartsWith('BKN-', $reservasi->kode_reservasi);
        $this->assertSame(75000, $reservasi->total_harga);
        $this->assertSame(Reservasi::PEMBAYARAN_MENUNGGU, $reservasi->status_pembayaran);
        $this->assertNull($reservasi->metode_pembayaran);

        $response->assertRedirect(route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi]));

        $buktiPage = $this->get(route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi]));
        $buktiPage->assertOk();
        $buktiPage->assertSee($reservasi->kode_reservasi);
        $buktiPage->assertSee('Menunggu Pembayaran di Kasir');
        $buktiPage->assertSee('QRIS');
        $buktiPage->assertSee('Tunai');
    }

    public function test_pengunjung_homestay_otomatis_mendapat_kode_reservasi_dan_bisa_cek_kode(): void
    {
        $checkIn = now()->addDays(2)->toDateString();
        $checkOut = now()->addDays(4)->toDateString();

        $response = $this->post(route('pengunjung.reservasi.homestay.store'), [
            'kamar_slug' => 'pondok-anggrek',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'jumlah_tamu' => 2,
            'no_hp' => '081234567890',
            'nama_pemesan' => 'Budi Santoso',
        ]);

        $reservasi = Reservasi::where('nama_tamu', 'Budi Santoso')->firstOrFail();

        $this->assertSame(900000, $reservasi->total_harga);
        $this->assertSame(Reservasi::STATUS_MENUNGGU, $reservasi->status);
        $this->assertSame(Reservasi::PEMBAYARAN_MENUNGGU, $reservasi->status_pembayaran);
        $response->assertRedirect(route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi]));

        $cek = $this->get(route('pengunjung.reservasi.cek', ['kode' => strtolower($reservasi->kode_reservasi)]));
        $cek->assertRedirect(route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi]));
    }

    public function test_admin_dapat_konfirmasi_pembayaran_ditempat_dengan_qris_atau_tunai(): void
    {
        $this->seed(ReservasiSeeder::class);
        $this->actingAsAdmin();
        $reservasi = Reservasi::where('kode_reservasi', 'BKN-20261024-0001')->firstOrFail();

        $response = $this->patch(route('admin.reservasi.bayar', $reservasi), [
            'metode_pembayaran' => Reservasi::METODE_QRIS,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('pembayaran_sukses');

        $reservasi->refresh();
        $this->assertSame(Reservasi::PEMBAYARAN_LUNAS, $reservasi->status_pembayaran);
        $this->assertSame(Reservasi::METODE_QRIS, $reservasi->metode_pembayaran);
        $this->assertSame(Reservasi::STATUS_DIKONFIRMASI, $reservasi->status);
        $this->assertNotNull($reservasi->dibayar_pada);

        $buktiPage = $this->get(route('pengunjung.reservasi.bukti', ['kode' => $reservasi->kode_reservasi]));
        $buktiPage->assertOk();
        $buktiPage->assertSee('Pembayaran Lunas di Tempat');
        $buktiPage->assertSee('Lunas (QRIS)');
    }

    public function test_admin_konfirmasi_pembayaran_menolak_metode_tidak_valid_atau_reservasi_dibatalkan(): void
    {
        $this->seed(ReservasiSeeder::class);
        $this->actingAsAdmin();
        $batal = Reservasi::where('status', Reservasi::STATUS_DIBATALKAN)->firstOrFail();

        $invalidMetode = $this->patch(route('admin.reservasi.bayar', $batal), [
            'metode_pembayaran' => 'Transfer',
        ]);
        $invalidMetode->assertSessionHasErrors('metode_pembayaran');

        $cancelled = $this->patch(route('admin.reservasi.bayar', $batal), [
            'metode_pembayaran' => Reservasi::METODE_TUNAI,
        ]);
        $cancelled->assertSessionHasErrors('pembayaran');
    }

    public function test_halaman_publik_tiket_homestay_login_dan_reservasi_tiket_admin_dapat_diakses(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('pengunjung.reservasi.tiket'))->assertOk();
        $this->get(route('pengunjung.reservasi.homestay'))->assertOk();

        $this->seed(ReservasiSeeder::class);
        $this->actingAsAdmin();

        $this->get(route('admin.reservasi-tiket.index'))
            ->assertOk()
            ->assertSee('Indra Wijayanto');
    }

    public function test_reservation_stepper_shows_only_step_numbers(): void
    {
        $html = view('components.pengunjung.stepper', ['currentStep' => 2])->render();

        foreach (range(1, 4) as $number) {
            $this->assertMatchesRegularExpression('/>\s*'.$number.'\s*<\/span>/', $html);
        }

        $this->assertStringNotContainsString('Pilih', $html);
        $this->assertStringNotContainsString('Isi Data', $html);
        $this->assertStringNotContainsString('Bayar di Tempat', $html);
        $this->assertStringNotContainsString('Selesai', $html);
    }
}
