<?php

use App\Http\Controllers\Api\FacilityApiController;
use App\Http\Controllers\Api\KeuanganLaporanController;
use App\Http\Controllers\Api\PekerjaController;
use App\Http\Controllers\Api\PromoApiController;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/pengunjung', function () {
        return response()->json([
            'success' => true,
            'message' => 'API Pengunjung berhasil diakses.',
        ]);
    });
    Route::get('/fasilitas', [FacilityApiController::class, 'index']);
    Route::get('/fasilitas/{slug}', [FacilityApiController::class, 'show']);
    Route::get('/promo', [PromoApiController::class, 'index']);
    Route::get('/promo/{id}', [PromoApiController::class, 'show'])->whereNumber('id');

    Route::middleware(['auth:sanctum', 'role:admin'])
    ->prefix('admin')
    ->group(function () {
        Route::apiResource('pekerja', PekerjaController::class);
    });
    Route::get('/reservasi/homestay', function () {
        return response()->json([
            'success' => true,
            'data'    => [
                [
                    'slug'            => 'pondok-anggrek',
                    'nama'            => 'Pondok Anggrek',
                    'harga_per_malam' => 450000,
                ],
                [
                    'slug'            => 'pondok-cempaka',
                    'nama'            => 'Pondok Cempaka',
                    'harga_per_malam' => 650000,
                ],
                [
                    'slug'            => 'pondok-mawar',
                    'nama'            => 'Pondok Mawar',
                    'harga_per_malam' => 350000,
                ],
            ],
        ]);
    });

    Route::post('/reservasi/homestay', function (Request $request) {
        $validated = $request->validate([
            'kamar_slug'   => ['required', 'in:pondok-anggrek,pondok-cempaka,pondok-mawar'],
            'check_in'     => ['required', 'date', 'after_or_equal:today'],
            'check_out'    => ['required', 'date', 'after:check_in'],
            'jumlah_tamu'  => ['required', 'integer', 'min:1', 'max:10'],
            'nama_pemesan' => ['required', 'string', 'min:2', 'max:120'],
            'no_hp'        => ['required', 'string', 'min:8', 'max:20'],
        ]);

        $kamar = [
            'pondok-anggrek' => ['nama' => 'Pondok Anggrek', 'harga' => 450000, 'unit' => 3],
            'pondok-cempaka' => ['nama' => 'Pondok Cempaka', 'harga' => 650000, 'unit' => 2],
            'pondok-mawar'   => ['nama' => 'Pondok Mawar', 'harga' => 350000, 'unit' => 1],
        ][$validated['kamar_slug']];

        $reservasiAktif = Reservasi::query()
            ->where('jenis', 'homestay')
            ->where('nama_layanan', $kamar['nama'])
            ->where('status', '!=', Reservasi::STATUS_DIBATALKAN)
            ->whereDate('tanggal_reservasi', '<', $validated['check_out'])
            ->whereDate('tanggal_checkout', '>', $validated['check_in'])
            ->count();

        if ($reservasiAktif >= $kamar['unit']) {
            return response()->json([
                'success' => false,
                'message' => 'Kamar penuh pada tanggal tersebut.',
            ], 409);
        }

        $jumlahMalam = now()->parse($validated['check_in'])
            ->diffInDays(now()->parse($validated['check_out']));

        $reservasi = Reservasi::create([
            'kode_reservasi'    => Reservasi::generateUniqueCode(),
            'nama_tamu'         => $validated['nama_pemesan'],
            'no_hp'             => $validated['no_hp'],
            'jenis'             => 'homestay',
            'nama_layanan'      => $kamar['nama'],
            'tanggal_reservasi' => $validated['check_in'],
            'tanggal_checkout'  => $validated['check_out'],
            'jumlah_tamu'       => $validated['jumlah_tamu'],
            'harga_per_malam'   => $kamar['harga'],
            'total_harga'       => $jumlahMalam * $kamar['harga'],
            'status'            => Reservasi::STATUS_MENUNGGU,
            'status_pembayaran' => Reservasi::PEMBAYARAN_MENUNGGU,
            'metode_pembayaran' => null,
            'dibayar_pada'      => null,
            'avatar_path'       => 'images/avatar-male.png',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi homestay berhasil dibuat.',
            'data'    => $reservasi,
        ], 201);
    });

    Route::post('/auth/login', function (Request $request) {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (
            ! $user
            || ! Hash::check($validated['password'], $user->password)
            || ! $user->is_active
            || ! $user->isAdmin()
        ) {
            return response()->json([
                'message' => 'Email atau password tidak valid untuk akun admin.',
            ], 401);
        }

        $token = $user->createToken('postman')->plainTextToken;

        return response()->json([
            'token' => $token,
        ]);
    });

    Route::get('/reservasi/{kode}', function (string $kode) {
        $reservasi = Reservasi::query()
            ->where('kode_reservasi', strtoupper($kode))
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data'    => $reservasi,
        ]);
    });

    Route::patch('/reservasi/{kode}/batalkan', function (string $kode) {
        $reservasi = Reservasi::query()
            ->where('kode_reservasi', strtoupper($kode))
            ->firstOrFail();

        if (
            $reservasi->status !== Reservasi::STATUS_MENUNGGU
            || $reservasi->sudah_lunas
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi ini tidak dapat dibatalkan.',
            ], 422);
        }

        $reservasi->update([
            'status' => Reservasi::STATUS_DIBATALKAN,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dibatalkan.',
            'data'    => $reservasi,
        ]);
    });

    Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
        Route::get('/reservasi', function (Request $request) {
            $reservasis = Reservasi::query()
                ->when(
                    $request->query('jenis'),
                    fn($query, $jenis) => $query->where('jenis', $jenis)
                )
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'data'    => $reservasis,
            ]);
        });

        Route::patch('/reservasi/{id}/pembayaran', function (Request $request, int $id) {
            $validated = $request->validate([
                'metode_pembayaran' => ['required', 'in:QRIS,Tunai'],
            ]);

            $reservasi = Reservasi::findOrFail($id);

            if ($reservasi->status === Reservasi::STATUS_DIBATALKAN) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reservasi yang dibatalkan tidak dapat dibayar.',
                ], 422);
            }

            $reservasi->update([
                'status_pembayaran' => Reservasi::PEMBAYARAN_LUNAS,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'dibayar_pada'      => now(),
                'status'            => $reservasi->status === Reservasi::STATUS_SELESAI
                    ? Reservasi::STATUS_SELESAI
                    : Reservasi::STATUS_DIKONFIRMASI,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dikonfirmasi.',
                'data'    => $reservasi,
            ]);
        });
        Route::get('/keuangan/laporan', [KeuanganLaporanController::class, 'index']);
        Route::get('/keuangan/laporan/export', [KeuanganLaporanController::class, 'export']);
        Route::get('/fasilitas', [FacilityApiController::class, 'adminIndex']);
        Route::get('/promo', [PromoApiController::class, 'adminIndex']);
    });
});
