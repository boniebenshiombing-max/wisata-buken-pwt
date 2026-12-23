<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ReservasiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminReservasiManualDisabledTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_reservasi_page_does_not_offer_manual_creation(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reservasi.index'));

        $response->assertOk();
        $response->assertDontSee('Reservasi manual');
        $response->assertDontSee('Tambah reservasi manual');
    }

    public function test_manual_reservation_endpoint_is_not_registered(): void
    {
        $this->assertFalse(Route::has('admin.reservasi.manual.store'));
    }

    public function test_admin_sidebar_uses_the_buken_logo_and_hides_quick_reservation(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reservasi.index'));

        $response->assertOk();
        $response->assertDontSee('Reservasi cepat');
        $response->assertSee('/images/logo-buken.jpg', false);
        $response->assertSee('alt="Logo Wisata Buken"', false);
    }

    public function test_reservation_rows_do_not_render_guest_avatar_images(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
        $this->seed(ReservasiSeeder::class);

        $response = $this->actingAs($admin)->get(route('admin.reservasi.index'));

        $response->assertOk();
        $response->assertSee('Indra Wijayanto');
        $response->assertDontSee('images/avatar-male.png', false);
        $response->assertDontSee('images/avatar-female.png', false);
    }
}
